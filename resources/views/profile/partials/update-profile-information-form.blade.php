<section class="max-w-xl">
    <header class="mb-8">
        <h2 class="text-2xl font-bold text-crextio-text font-display tracking-tight uppercase">
            {{ __('Account Essence') }}
        </h2>
        <p class="mt-2 text-sm text-gray-500 leading-relaxed font-medium">
            {{ __("Refine your digital presence by updating your core identity and visuals.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-8 space-y-8" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Picture Section -->
        <div class="flex flex-col sm:flex-row items-center gap-8 p-6 bg-gray-50/50 rounded-3xl border border-gray-100/80 mb-10 group transition-all duration-300 hover:shadow-soft">
            <div class="relative" x-data="{ photoName: null, photoPreview: null }">
                <!-- Current Profile Photo -->
                <div class="h-32 w-32 rounded-2xl overflow-hidden ring-4 ring-white shadow-soft transition-transform duration-500 group-hover:scale-[1.02] bg-white">
                    <template x-if="! photoPreview">
                        @if($user->profile_picture)
                            <img src="{{ Storage::url($user->profile_picture) }}" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full bg-crextio-accent flex items-center justify-center text-gray-900 font-black text-4xl">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @endif
                    </template>
                    
                    <!-- New Photo Preview -->
                    <template x-if="photoPreview">
                        <img :src="photoPreview" class="h-full w-full object-cover">
                    </template>
                </div>

                <!-- Upload Overlay -->
                <label for="profile_picture" class="absolute -bottom-2 -right-2 p-2.5 bg-white rounded-xl shadow-md border border-gray-100 cursor-pointer hover:bg-gray-50 transition-all duration-200 group/label hover:border-crextio-accent">
                    <svg class="w-5 h-5 text-gray-600 transition-colors group-hover/label:text-crextio-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <input type="file" id="profile_picture" name="profile_picture" class="hidden" 
                           accept="image/*"
                           @change="
                                photoName = $event.target.files[0].name;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    photoPreview = e.target.result;
                                };
                                reader.readAsDataURL($event.target.files[0]);
                           ">
                </label>
            </div>

            <div class="flex-1 text-center sm:text-left">
                <h3 class="text-base font-bold text-gray-900 mb-1">Visual Identity</h3>
                <p class="text-xs text-gray-500 mb-4 leading-relaxed max-w-[200px]">Update your avatar to keep your profile fresh. Max 2MB, JPG/PNG preferred.</p>
                <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-8">
            <!-- Name -->
            <div class="col-span-full">
                <x-input-label for="name" :value="__('Full Name')" class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1" />
                <x-text-input id="name" name="name" type="text" class="w-full h-12 bg-white border-gray-200 rounded-2xl focus:ring-crextio-accent transition-all hover:border-gray-300 shadow-sm" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <!-- Email -->
            <div class="col-span-full">
                <x-input-label for="email" :value="__('Email Address')" class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1" />
                <x-text-input id="email" name="email" type="email" class="w-full h-12 bg-white border-gray-200 rounded-2xl focus:ring-crextio-accent transition-all hover:border-gray-300 shadow-sm" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <p class="text-sm mt-3 text-red-500 font-bold flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        {{ __('Pending verification.') }}
                    </p>
                @endif
            </div>

            <!-- Phone -->
            <div>
                <x-input-label for="phone" :value="__('Phone Number')" class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1" />
                <x-text-input id="phone" name="phone" type="text" class="w-full h-12 bg-white border-gray-200 rounded-2xl focus:ring-crextio-accent transition-all hover:border-gray-300 shadow-sm" :value="old('phone', $user->phone)" autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <!-- DOB -->
            <div>
                <x-input-label for="dob" :value="__('Date of Birth')" class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1" />
                <x-text-input id="dob" name="dob" type="date" class="w-full h-12 bg-white border-gray-200 rounded-2xl focus:ring-crextio-accent transition-all hover:border-gray-300 shadow-sm" :value="old('dob', $user->dob)" />
                <x-input-error class="mt-2" :messages="$errors->get('dob')" />
            </div>

            <!-- Address -->
            <div class="col-span-full">
                <x-input-label for="address" :value="__('Physical Address')" class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1" />
                <x-text-input id="address" name="address" type="text" class="w-full h-12 bg-white border-gray-200 rounded-2xl focus:ring-crextio-accent transition-all hover:border-gray-300 shadow-sm" :value="old('address', $user->address)" autocomplete="street-address" />
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
        </div>

        <div class="flex items-center gap-6 pt-10 border-t border-gray-100">
            <button type="submit" class="px-12 py-4 bg-crextio-text hover:bg-gray-800 text-white font-black rounded-2xl transition-all duration-300 shadow-soft hover:shadow-xl active:scale-95 text-sm uppercase tracking-widest">
                {{ __('Update Profile') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div 
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    x-init="setTimeout(() => show = false, 4000)"
                    class="flex items-center text-emerald-600 gap-2 font-bold"
                >
                    <div class="h-8 w-8 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm tracking-tight">{{ __('Saved successfully.') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>
