@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Settings Sidebar -->
        <div class="w-full lg:w-64 flex-shrink-0">
            <nav class="space-y-1">
                <a href="#"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium bg-gray-100 text-gray-900 rounded-lg">
                    <i class="fa-regular fa-user w-5 text-center"></i> Profile
                </a>
                <a href="{{ route('profile.password') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">
                    <i class="fa-solid fa-lock w-5 text-center"></i> Password
                </a>
                <a href="{{ route('profile.team') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">
                    <i class="fa-solid fa-users w-5 text-center"></i> Team
                </a>
                <a href="{{ route('profile.billing') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">
                    <i class="fa-solid fa-credit-card w-5 text-center"></i> Billing
                </a>
                <a href="{{ route('profile.security') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">
                    <i class="fa-solid fa-shield-halved w-5 text-center"></i> Security
                </a>
                <a href="{{ route('profile.integrations') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">
                    <i class="fa-solid fa-plug w-5 text-center"></i> Integrations
                </a>
            </nav>
        </div>

        <!-- Main Settings Content -->
        <div class="flex-1">
            <div class="mb-8">
                <h2 class="text-lg font-bold text-gray-900">Profile</h2>
                <p class="text-sm text-gray-500">Update your photo and personal details here.</p>
            </div>

            <form class="space-y-8" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Profile Header -->
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <div class="flex flex-col sm:flex-row items-center gap-6 mb-6">
                        <div class="relative group">
                            <div class="w-48 h-48">
                                <input type="file" 
                                    class="filepond" 
                                    name="avatar" 
                                    accept="image/png, image/jpeg, image/jpg"
                                    data-max-file-size="2MB"
                                    @if(Auth::user()->avatar) data-avatar="{{ Storage::url(Auth::user()->avatar) }}" data-avatar-path="{{ Auth::user()->avatar }}" @endif>
                            </div>
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <h3 class="text-sm font-bold text-gray-900">Profile Photo</h3>
                            <p class="text-xs text-gray-500 mt-1">Upload a new photo or delete the current one.
                            </p>
                        </div>
                       
                    </div>

                    <!-- FilePond Upload -->

                </div>

                <!-- Form Fields -->
                <div class="bg-white border border-gray-200 rounded-xl p-6 mt-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email
                                Address</label>
                            <div class="relative">
                                <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                    class="w-full pl-10 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                    required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Role /
                                Title</label>
                            <input type="text" name="role" value="{{ old('role', Auth::user()->role) }}"
                                class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        </div>
                    </div>

                     <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                        <div class="relative">
                            <i class="fa-regular fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                                class="w-full pl-10 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Bio</label>
                        <textarea rows="4" name="bio"
                            class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">{{ old('bio', Auth::user()->bio) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1.5">Brief description for your profile. URLs
                            are hyperlinked.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Country</label>
                            <select name="country" id="countrySelect"
                                class="w-full px-3 py-2 bg-white  rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                <option value="">Select a country</option>
                                <!-- Options populated by JS -->
                                @if(Auth::user()->country)
                                    <option value="{{ Auth::user()->country }}" selected>{{ Auth::user()->country }}</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm p-y-10 font-medium text-gray-700 mb-1.5">Timezone</label>
                            <select name="timezone"
                                class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                <option value="">Select a timezone</option>
                                <option value="PST" {{ old('timezone', Auth::user()->timezone) == 'PST' ? 'selected' : '' }}>
                                    Pacific Standard Time (PST)</option>
                                <option value="EST" {{ old('timezone', Auth::user()->timezone) == 'EST' ? 'selected' : '' }}>
                                    Eastern Standard Time (EST)</option>
                                <option value="GMT" {{ old('timezone', Auth::user()->timezone) == 'GMT' ? 'selected' : '' }}>
                                    Greenwich Mean Time (GMT)</option>
                                <option value="AEST" {{ old('timezone', Auth::user()->timezone) == 'AEST' ? 'selected' : '' }}>
                                    Australian Eastern Standard Time (AEST)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Social Media Links -->
                    <div class="pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">Social Media</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">X (Twitter)</label>
                                <div class="relative">
                                    <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                        <i class="fa-brands fa-x-twitter text-gray-400"></i>
                                    </div>
                                    <input type="url" name="twitter" value="{{ old('twitter', Auth::user()->twitter) }}"
                                        placeholder="https://x.com/username"
                                        class="w-full pl-10 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">YouTube</label>
                                <div class="relative">
                                    <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                        <i class="fa-brands fa-youtube text-red-600"></i>
                                    </div>
                                    <input type="url" name="youtube" value="{{ old('youtube', Auth::user()->youtube) }}"
                                        placeholder="https://youtube.com/@channel"
                                        class="w-full pl-10 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Instagram</label>
                                <div class="relative">
                                    <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                        <i class="fa-brands fa-instagram text-pink-600"></i>
                                    </div>
                                    <input type="url" name="instagram" value="{{ old('instagram', Auth::user()->instagram) }}"
                                        placeholder="https://instagram.com/username"
                                        class="w-full pl-10 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">TikTok</label>
                                <div class="relative">
                                    <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                        <i class="fa-brands fa-tiktok text-gray-900"></i>
                                    </div>
                                    <input type="url" name="tiktok" value="{{ old('tiktok', Auth::user()->tiktok) }}"
                                        placeholder="https://tiktok.com/@username"
                                        class="w-full pl-10 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-light shadow-glow transition-all">Save
                        Changes</button>
                </div>
                </div>

                

            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                console.log('DOM loaded, checking for FilePond...');

                // Check if FilePond is available
                if (typeof FilePond === 'undefined') {
                    console.error('FilePond is not loaded! Check if Vite compiled the assets.');
                    return;
                }

                console.log('FilePond is available:', FilePond);

                // Initialize FilePond
                const inputElement = document.querySelector('input.filepond');
                console.log('Input element found:', inputElement);

                if (inputElement) {
                    try {
                        // Check if user has an existing avatar
                        const avatarUrl = inputElement.dataset.avatar;
                        const avatarPath = inputElement.dataset.avatarPath;

                        const pondConfig = {
                            server: {
                                process: {
                                    url: '{{ route("profile.avatar.upload") }}',
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    onload: (response) => {
                                        console.log('Upload successful:', response);
                                        showToast('Avatar uploaded successfully!');
                                        setTimeout(() => window.location.reload(), 1000);
                                        return response;
                                    },
                                    onerror: (response) => {
                                        console.error('Upload error:', response);
                                        return response;
                                    }
                                },
                                revert: null,
                                restore: null,
                                load: (source, load, error, progress, abort, headers) => {
                                    console.log('Loading existing file:', source);
                                    fetch(source)
                                        .then(res => res.blob())
                                        .then(load)
                                        .catch(err => {
                                            console.error('Error loading file:', err);
                                            error(err);
                                        });
                                },
                                fetch: null
                            },
                            acceptedFileTypes: ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'],
                            maxFileSize: '2MB',
                            labelIdle: 'Drag & Drop your picture or <span class="filepond--label-action">Browse</span>',
                            imagePreviewHeight: 170,
                            imageCropAspectRatio: '1:1',
                            imageResizeTargetWidth: 200,
                            imageResizeTargetHeight: 200,
                            stylePanelLayout: 'compact circle',
                            styleLoadIndicatorPosition: 'center bottom',
                            styleProgressIndicatorPosition: 'right bottom',
                            styleButtonRemoveItemPosition: 'center bottom',
                            styleButtonProcessItemPosition: 'right bottom',
                            credits: false,
                        };

                        // If user has avatar, add it to files array
                        if (avatarUrl && avatarPath) {
                            pondConfig.files = [{
                                source: avatarUrl,
                                options: {
                                    type: 'local'
                                }
                            }];
                        }

                        const pond = FilePond.create(inputElement, pondConfig);

                        console.log('FilePond initialized successfully:', pond);
                    } catch (error) {
                        console.error('Error initializing FilePond:', error);
                    }
                } else {
                    console.error('Input element with class "filepond" not found');
                }
                // Fetch countries
                const countrySelect = document.getElementById('countrySelect');
                if (countrySelect) {
                    fetch('https://restcountries.com/v3.1/all?fields=name,flags,cca2')
                        .then(response => response.json())
                        .then(data => {
                            // Sort countries by name
                            data.sort((a, b) => a.name.common.localeCompare(b.name.common));
                            
                            // Get current user country to preserve selection
                            const currentCountry = "{{ Auth::user()->country }}";
                            
                            // Prepare options for TomSelect
                            const options = data.map(country => ({
                                value: country.name.common,
                                text: country.name.common,
                                flag: country.flags.svg, // Use SVG for better quality
                                code: country.cca2
                            }));

                            // Initialize TomSelect
                            new TomSelect('#countrySelect', {
                                options: options,
                                items: currentCountry ? [currentCountry] : [],
                                valueField: 'value',
                                labelField: 'text',
                                searchField: 'text',
                                placeholder: 'Select a country...',
                                render: {
                                    option: function(data, escape) {
                                        return `<div class="flex items-center gap-2 py-1">
                                            <img src="${escape(data.flag)}" class="w-5 h-auto rounded-sm shadow-sm" alt="flag">
                                            <span>${escape(data.text)}</span>
                                        </div>`;
                                    },
                                    item: function(data, escape) {
                                        return `<div class="flex items-center gap-2">
                                            <img src="${escape(data.flag)}" class="w-5 h-auto rounded-sm shadow-sm" alt="flag">
                                            <span>${escape(data.text)}</span>
                                        </div>`;
                                    }
                                }
                            });
                        })
                        .catch(error => console.error('Error fetching countries:', error));
                }
            });
        </script>
    @endpush
@endsection