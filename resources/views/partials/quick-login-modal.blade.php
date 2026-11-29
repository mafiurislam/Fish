<!-- Customer Quick Login Modal (Name & Phone Only) -->
<div id="quickLoginModal" 
     class="fixed inset-0 z-50 overflow-y-auto hidden" 
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true">
    
    <!-- Backdrop with blur -->
    <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" onclick="closeQuickLoginModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100 p-6 sm:p-8">
            
            <!-- Close Button -->
            <button type="button" 
                    onclick="closeQuickLoginModal()" 
                    class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition text-lg leading-none cursor-pointer">
                &times;
            </button>

            <!-- Brand Icon / Fish Badge -->
            <div class="text-center mb-5">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center mx-auto text-2xl shadow-lg shadow-emerald-500/30 mb-3">
                    🐠
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 font-heading">অর্ডার করতে লগইন করুন</h3>
                <p class="text-xs text-slate-500 mt-1">
                    সহজেই অর্ডার করতে আপনার নাম ও ফোন নম্বর দিন। একবার দিলেই যথেষ্ট!
                </p>
            </div>

            <!-- Error Banner -->
            <div id="quickLoginError" class="hidden mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                <span class="text-rose-500 font-bold">⚠️</span>
                <span id="quickLoginErrorText"></span>
            </div>

            <!-- Login Form (Only Name and Phone Number) -->
            <form id="quickLoginForm" onsubmit="submitQuickLogin(event)" class="space-y-4">
                @csrf
                
                <!-- Field 1: Name (Mandatory, First) -->
                <div>
                    <label for="ql_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        ১. আপনার নাম <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text" 
                               id="ql_name" 
                               name="name" 
                               required 
                               placeholder="আপনার সম্পূর্ণ নাম লিখুন" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
                    </div>
                </div>

                <!-- Field 2: Phone Number (Mandatory, Second) -->
                <div>
                    <label for="ql_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        ২. মোবাইল নম্বর <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none font-bold text-xs">
                            🇮🇳 +91
                        </span>
                        <input type="tel" 
                               id="ql_phone" 
                               name="phone" 
                               required 
                               maxlength="15"
                               placeholder="১০ সংখ্যার মোবাইল নম্বর" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-16 pr-4 py-2.5 text-sm text-slate-900 font-mono placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">অর্ডার আপডেট ও ডেলিভারি কনফার্মেশনের জন্য এই নম্বর ব্যবহৃত হবে।</p>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        id="ql_submit_btn"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm py-3 px-4 rounded-xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 active:scale-[0.99] transition duration-150 flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <span>লগইন ও এগিয়ে যান</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>

            <div class="mt-4 text-center">
                <span class="text-[11px] text-slate-400">
                    🔒 সুরক্ষিত ও গোপনীয় • কোনো পাসওয়ার্ডের প্রয়োজন নেই
                </span>
            </div>

        </div>
    </div>
</div>
