<!-- Pincode Checker Modal -->
<div x-show="pincodeModalOpen"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true"
     x-data="{
         inputPin: '',
         pinResult: null,
         pinLoading: false,
         verifyPincode(pinToTest = null) {
             const pin = pinToTest || this.inputPin;
             if (!pin || pin.length < 5) return;
             this.pinLoading = true;
             this.pinResult = null;
             fetch('{{ route('api.check.pincode') }}?pincode=' + encodeURIComponent(pin))
                 .then(r => r.json().then(data => ({ status: r.status, body: data })))
                 .then(res => {
                     this.pinLoading = false;
                     this.pinResult = res.body;
                     if (res.status === 200) {
                         $data.currentPincode = res.body.pincode;
                         $data.currentArea = res.body.area_name;
                     }
                 })
                 .catch(() => { this.pinLoading = false; });
         }
     }">

    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Backdrop -->
        <div x-show="pincodeModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="pincodeModalOpen = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div x-show="pincodeModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle w-full max-w-lg mx-auto border border-slate-100">
            
            <div class="p-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">📍</span>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 font-heading">Choose Your Delivery Location</h3>
                            <p class="text-xs text-slate-500">Check availability of 2-Hour Express Delivery in your area.</p>
                        </div>
                    </div>
                    <button type="button" @click="pincodeModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Enter 6-Digit PIN Code</label>
                    <div class="flex gap-2">
                        <input type="text"
                               x-model="inputPin"
                               maxlength="6"
                               placeholder="e.g. 560001, 560034"
                               @keydown.enter.prevent="verifyPincode()"
                               class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold tracking-wider focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">
                        <button type="button"
                                @click="verifyPincode()"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition">
                            <span x-show="!pinLoading">Check</span>
                            <span x-show="pinLoading" class="animate-spin">⌛</span>
                        </button>
                    </div>

                    <!-- Result Box -->
                    <template x-if="pinResult">
                        <div class="mt-4 p-3.5 rounded-2xl text-xs"
                             :class="pinResult.serviceable ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-rose-50 border border-rose-200 text-rose-800'">
                            <div class="flex items-start gap-2">
                                <span x-text="pinResult.serviceable ? '✅' : '❌'" class="text-base"></span>
                                <div>
                                    <div class="font-bold text-sm" x-text="pinResult.message"></div>
                                    <template x-if="pinResult.serviceable">
                                        <div class="mt-1 space-y-0.5 text-emerald-700 font-medium">
                                            <div>⚡ Delivery Speed: <span class="font-bold" x-text="pinResult.estimated_hours + ' Hours Express'"></span></div>
                                            <div>🛵 Standard Charge: <span class="font-bold" x-text="'₹' + pinResult.delivery_charge"></span> (FREE above ₹499)</div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Popular Delivery Areas -->
                    <div class="mt-5">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Available Delivery Zones</div>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" @click="verifyPincode('560001')" class="bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200/80 transition">
                                Indiranagar (560001)
                            </button>
                            <button type="button" @click="verifyPincode('560034')" class="bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200/80 transition">
                                Koramangala (560034)
                            </button>
                            <button type="button" @click="verifyPincode('560102')" class="bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200/80 transition">
                                HSR Layout (560102)
                            </button>
                            <button type="button" @click="verifyPincode('560100')" class="bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200/80 transition">
                                Electronic City (560100)
                            </button>
                            <button type="button" @click="verifyPincode('560066')" class="bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200/80 transition">
                                Whitefield (560066)
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 px-6 py-3.5 flex justify-end">
                <button type="button" @click="pincodeModalOpen = false" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
