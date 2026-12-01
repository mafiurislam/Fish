@push('scripts')
<script>
window.productMediaUploader = function (config) {
    const CHUNK_SIZE = 256 * 1024; // 256KB chunks for reliable 50-200MB video uploads on any server

    return {
        primary: {
            url: null,
            isVideo: false,
            progress: 0,
            status: 'idle', // idle | uploading | done | error
            path: '',
            error: ''
        },
        gallery: [],
        submitting: false,
        submitError: '',
        _inFlight: new Set(),
        _uploadQueue: Promise.resolve(),
        _csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || config.csrfToken,

        get isUploading() {
            return this.primary.status === 'uploading' || this.gallery.some(g => g.status === 'uploading');
        },

        get overallProgress() {
            const active = [];
            if (this.primary.status === 'uploading') active.push(this.primary.progress);
            this.gallery.forEach(g => {
                if (g.status === 'uploading') active.push(g.progress);
            });
            if (active.length === 0) return 100;
            return Math.round(active.reduce((a, b) => a + b, 0) / active.length);
        },

        get hasUploadError() {
            return this.primary.status === 'error' || this.gallery.some(g => g.status === 'error');
        },

        _track(promise) {
            this._inFlight.add(promise);
            promise.finally(() => this._inFlight.delete(promise));
            return promise;
        },

        async _refreshCsrfToken() {
            if (!config.csrfRefreshUrl) return this._csrfToken;
            try {
                const res = await fetch(config.csrfRefreshUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.token) {
                    this._csrfToken = data.token;
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', data.token);
                    document.querySelectorAll('input[name="_token"]').forEach(el => {
                        el.value = data.token;
                    });
                }
            } catch (_) {}
            return this._csrfToken;
        },

        _postXhr(buildFormData, onProgress, allowRetry = true) {
            return new Promise((resolve, reject) => {
                const fd = buildFormData();
                fd.set('_token', this._csrfToken);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', config.uploadUrl, true);
                xhr.withCredentials = true;
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('X-CSRF-TOKEN', this._csrfToken);

                xhr.upload.onprogress = (ev) => {
                    if (ev.lengthComputable && onProgress) {
                        onProgress(ev.loaded / ev.total);
                    }
                };

                xhr.onload = async () => {
                    if (xhr.status === 419 && allowRetry) {
                        await this._refreshCsrfToken();
                        this._postXhr(buildFormData, onProgress, false).then(resolve).catch(reject);
                        return;
                    }
                    let data = {};
                    try { data = JSON.parse(xhr.responseText || '{}'); } catch (_) {}
                    if (xhr.status >= 200 && xhr.status < 300 && data.success) {
                        resolve(data);
                    } else {
                        reject(new Error(data.message || `Upload failed (${xhr.status})`));
                    }
                };

                xhr.onerror = () => reject(new Error('Network error during upload.'));
                xhr.send(fd);
            });
        },

        async _uploadFile(file, role, onProgress) {
            if (file.size <= CHUNK_SIZE) {
                return await this._postXhr(() => {
                    const fd = new FormData();
                    fd.append('file', file);
                    fd.append('role', role);
                    fd.append('original_name', file.name);
                    return fd;
                }, (ratio) => onProgress(Math.round(ratio * 100)));
            }

            const totalChunks = Math.ceil(file.size / CHUNK_SIZE);
            const uploadId = `${Date.now()}_${Math.random().toString(36).slice(2, 10)}`;
            let lastRes = null;

            for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                const start = chunkIndex * CHUNK_SIZE;
                const end = Math.min(start + CHUNK_SIZE, file.size);
                const chunk = file.slice(start, end);

                lastRes = await this._postXhr(() => {
                    const fd = new FormData();
                    fd.append('file', chunk, file.name);
                    fd.append('role', role);
                    fd.append('original_name', file.name);
                    fd.append('upload_id', uploadId);
                    fd.append('chunk_index', String(chunkIndex));
                    fd.append('total_chunks', String(totalChunks));
                    return fd;
                }, (chunkRatio) => {
                    const pct = Math.round(((chunkIndex + chunkRatio) / totalChunks) * 100);
                    onProgress(Math.min(99, pct));
                });
            }

            onProgress(100);
            return lastRes;
        },

        handlePrimaryFile(e) {
            const file = e.target.files && e.target.files[0];
            e.target.value = '';
            if (!file) return;

            this.submitError = '';
            this.primary.url = URL.createObjectURL(file);
            this.primary.isVideo = file.type.startsWith('video/');
            this.primary.status = 'uploading';
            this.primary.progress = 0;
            this.primary.path = '';
            this.primary.error = '';

            const p = this._uploadFile(file, 'primary', (pct) => {
                this.primary.progress = pct;
            }).then((res) => {
                this.primary.path = res.path;
                this.primary.progress = 100;
                this.primary.status = 'done';
            }).catch((err) => {
                this.primary.status = 'error';
                this.primary.error = err.message || 'Upload failed';
            });

            this._track(p);
        },

        _enqueue(taskFn) {
            const p = this._uploadQueue.then(() => taskFn(), () => taskFn());
            this._uploadQueue = p.catch(() => {});
            return this._track(p);
        },

        handleGalleryFiles(e) {
            const files = Array.from(e.target.files || []);
            e.target.value = '';
            if (files.length === 0) return;

            this.submitError = '';

            files.forEach((file) => {
                const item = {
                    id: `${Date.now()}_${Math.random().toString(36).slice(2, 8)}`,
                    url: URL.createObjectURL(file),
                    isVideo: file.type.startsWith('video/'),
                    name: file.name,
                    progress: 0,
                    status: 'uploading',
                    path: '',
                    error: ''
                };
                this.gallery.push(item);
                const reactiveItem = this.gallery[this.gallery.length - 1];

                this._enqueue(async () => {
                    try {
                        const res = await this._uploadFile(file, 'gallery', (pct) => {
                            reactiveItem.progress = pct;
                        });
                        reactiveItem.path = res.path;
                        reactiveItem.progress = 100;
                        reactiveItem.status = 'done';
                    } catch (err) {
                        reactiveItem.status = 'error';
                        reactiveItem.error = err.message || 'Upload failed';
                    }
                });
            });
        },

        removeGalleryItem(id) {
            this.gallery = this.gallery.filter(g => g.id !== id);
        },

        async submitForm(e) {
            if (this.submitting) return;
            const form = e.target;

            if (!config.isEdit && !this.primary.path && this.primary.status !== 'uploading') {
                this.submitError = 'Please select a Thumbnail image or video first.';
                return;
            }

            this.submitting = true;
            this.submitError = '';

            if (this._inFlight.size > 0) {
                await Promise.allSettled(Array.from(this._inFlight));
            }

            if (this.hasUploadError) {
                this.submitting = false;
                this.submitError = 'One or more media files failed to upload. Please remove or re-select them.';
                return;
            }

            if (!config.isEdit && !this.primary.path) {
                this.submitting = false;
                this.submitError = 'Please select a Thumbnail image or video first.';
                return;
            }

            try {
                const sendSubmit = async () => {
                    const formData = new FormData(form);
                    formData.set('_token', this._csrfToken);
                    return await fetch(form.action, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': this._csrfToken
                        },
                        body: formData
                    });
                };

                let res = await sendSubmit();
                if (res.status === 419) {
                    await this._refreshCsrfToken();
                    res = await sendSubmit();
                }

                const data = await res.json().catch(() => ({}));
                if (res.ok && data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }

                if (data.errors) {
                    const firstKey = Object.keys(data.errors)[0];
                    this.submitError = (firstKey && data.errors[firstKey][0]) || data.message || 'Validation failed.';
                } else {
                    this.submitError = data.message || 'Failed to save product. Please try again.';
                }
            } catch (err) {
                this.submitError = 'Network error while saving product. Please try again.';
            }

            this.submitting = false;
        }
    };
};
</script>
@endpush
