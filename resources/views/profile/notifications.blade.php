@extends('layouts.app')

@section('title', 'Security')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Settings Sidebar -->
        @include('partials.settings-sidebar')

        <!-- Main Content -->
        <div class="flex-1 space-y-6">
            <div class="mb-8">
                <h2 class="text-lg font-bold text-gray-900">Security</h2>
                <p class="text-sm text-gray-500">Manage your account security and active sessions.</p>
            </div>

            <!-- Two-Factor Authentication -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 mb-1">Two-Factor Authentication</h3>
                        <p class="text-sm text-gray-500">Add an extra layer of security to your account.</p>
                    </div>
                    <span
                        class="px-2 py-1 text-xs font-medium rounded-full {{ $user->two_factor_confirmed_at ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $user->two_factor_confirmed_at ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>

                @if($user->two_factor_confirmed_at)
                    <!-- 2FA is enabled -->
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-shield-check text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Two-Factor Authentication is Active</h4>
                                    <p class="text-xs text-gray-500">Your account is protected with 2FA</p>
                                </div>
                            </div>
                            <button type="button" onclick="disable2FA()"
                                class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                Disable
                            </button>
                        </div>
                    </div>
                @else
                    <!-- 2FA is disabled - show enable options -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-mobile-screen text-primary"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-medium text-gray-900">Authenticator App</h4>
                                <p class="text-xs text-gray-500">Use an app like Google Authenticator or Authy</p>
                            </div>
                            <button type="button" onclick="enable2FA()"
                                class="px-4 py-2 text-sm font-medium text-primary bg-white border border-primary rounded-lg hover:bg-primary hover:text-white transition-all">
                                Enable
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Active Sessions -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 mb-1">Active Sessions</h3>
                        <p class="text-sm text-gray-500">Manage devices where you're currently signed in.</p>
                    </div>
                    <button type="button" onclick="revokeAllSessions()"
                        class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                        Sign Out All
                    </button>
                </div>

                <div class="space-y-3">
                    @foreach($sessions as $session)
                        <div
                            class="flex items-start gap-4 p-4 {{ $session['is_current'] ? 'bg-green-50 border border-green-200' : 'bg-gray-50' }} rounded-lg">
                            <div
                                class="w-10 h-10 {{ $session['is_current'] ? 'bg-green-100' : 'bg-gray-200' }} rounded-lg flex items-center justify-center flex-shrink-0">
                                <i
                                    class="fa-solid fa-desktop {{ $session['is_current'] ? 'text-green-600' : 'text-gray-600' }}"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $session['device'] }}</h4>
                                    @if($session['is_current'])
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                            Current
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500">{{ $session['location'] }} • Last active
                                    {{ $session['last_active'] }}</p>
                                <p class="text-xs text-gray-400 mt-1">IP: {{ $session['ip_address'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Security Settings -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Security Preferences</h3>

                <form id="securityPreferencesForm">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Login Alerts</h4>
                                <p class="text-xs text-gray-500">Get notified when someone logs into your account</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="login_alerts" class="sr-only peer" {{ $securitySettings->login_alerts ? 'checked' : '' }}
                                    onchange="updateSecurityPreferences()">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Suspicious Activity Alerts</h4>
                                <p class="text-xs text-gray-500">Alert me about unusual account activity</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="suspicious_activity_alerts" class="sr-only peer" {{ $securitySettings->suspicious_activity_alerts ? 'checked' : '' }}
                                    onchange="updateSecurityPreferences()">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Password Changes</h4>
                                <p class="text-xs text-gray-500">Require email confirmation for password changes</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="password_change_confirmation" class="sr-only peer" {{ $securitySettings->password_change_confirmation ? 'checked' : '' }}
                                    onchange="updateSecurityPreferences()">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Danger Zone -->
            <div class="bg-white border border-red-200 rounded-xl p-6">
                <h3 class="text-base font-semibold text-red-600 mb-4">Danger Zone</h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">Revoke All Access Tokens</h4>
                            <p class="text-xs text-gray-500">Sign out all devices and revoke API access</p>
                        </div>
                        <button type="button" onclick="revokeAllSessions()"
                            class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                            Revoke
                        </button>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">Delete Account</h4>
                            <p class="text-xs text-gray-500">Permanently delete your account and all data</p>
                        </div>
                        <button type="button" onclick="deleteAccount()"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-all">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2FA Setup Modal -->
    <div id="twoFactorModal" class="fixed inset-0 bg-gray-900/50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Enable Two-Factor Authentication</h3>
                <button type="button" onclick="closeTwoFactorModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div id="qrCodeStep" class="space-y-4">
                <p class="text-sm text-gray-600">Scan this QR code with your authenticator app:</p>
                <div id="qrCodeContainer" class="flex justify-center p-4 bg-gray-50 rounded-lg"></div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <p class="text-xs text-blue-800">
                        <strong>Manual Entry:</strong><br>
                        <code id="secretKey" class="text-xs bg-white px-2 py-1 rounded"></code>
                    </p>
                </div>
                <button type="button" onclick="showConfirmStep()"
                    class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-light transition-all">
                    Continue
                </button>
            </div>

            <div id="confirmStep" class="space-y-4 hidden">
                <p class="text-sm text-gray-600">Enter the 6-digit code from your authenticator app:</p>
                <input type="text" id="confirmCode" maxlength="6" placeholder="000000"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg text-center text-2xl tracking-widest focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none">
                <button type="button" onclick="confirm2FA()"
                    class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-light transition-all">
                    Verify & Enable
                </button>
            </div>

            <div id="recoveryCodesStep" class="space-y-4 hidden">
                <p class="text-sm text-gray-600">Save these recovery codes in a safe place:</p>
                <div id="recoveryCodesContainer" class="bg-gray-50 p-4 rounded-lg">
                    <div id="recoveryCodes" class="grid grid-cols-2 gap-2 font-mono text-sm"></div>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-xs text-yellow-800">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        These codes can be used to access your account if you lose your device.
                    </p>
                </div>
                <button type="button" onclick="finishSetup()"
                    class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-light transition-all">
                    I've Saved My Codes
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function enable2FA() {
                fetch('{{ route('profile.security.2fa.enable') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('qrCodeContainer').innerHTML = data.qr_code;
                        document.getElementById('secretKey').textContent = data.secret;
                        document.getElementById('twoFactorModal').classList.remove('hidden');
                    });
            }

            function showConfirmStep() {
                document.getElementById('qrCodeStep').classList.add('hidden');
                document.getElementById('confirmStep').classList.remove('hidden');
            }

            function confirm2FA() {
                const code = document.getElementById('confirmCode').value;

                fetch('{{ route('profile.security.2fa.confirm') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ code })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const codesHtml = data.recovery_codes.map(code =>
                                `<div class="bg-white px-3 py-2 rounded text-center">${code}</div>`
                            ).join('');
                            document.getElementById('recoveryCodes').innerHTML = codesHtml;
                            document.getElementById('confirmStep').classList.add('hidden');
                            document.getElementById('recoveryCodesStep').classList.remove('hidden');
                        } else {
                            alert('Invalid code. Please try again.');
                        }
                    });
            }

            function finishSetup() {
                window.location.reload();
            }

            function disable2FA() {
                if (confirm('Are you sure you want to disable two-factor authentication?')) {
                    fetch('{{ route('profile.security.2fa.disable') }}', {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(() => window.location.reload());
                }
            }

            function closeTwoFactorModal() {
                document.getElementById('twoFactorModal').classList.add('hidden');
                document.getElementById('qrCodeStep').classList.remove('hidden');
                document.getElementById('confirmStep').classList.add('hidden');
                document.getElementById('recoveryCodesStep').classList.add('hidden');
            }

            function updateSecurityPreferences() {
                const form = document.getElementById('securityPreferencesForm');
                const formData = new FormData(form);

                fetch('{{ route('profile.security.preferences') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        login_alerts: formData.get('login_alerts') === 'on',
                        suspicious_activity_alerts: formData.get('suspicious_activity_alerts') === 'on',
                        password_change_confirmation: formData.get('password_change_confirmation') === 'on'
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Toastify({
                                text: "Security preferences updated",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
                            }).showToast();
                        }
                    });
            }

            function revokeAllSessions() {
                if (confirm('This will sign you out of all other devices. Continue?')) {
                    const password = prompt('Please enter your password to confirm:');
                    if (password) {
                        fetch('{{ route('profile.security.sessions.revoke') }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ password })
                        })
                            .then(() => {
                                alert('All other sessions have been revoked.');
                                window.location.reload();
                            });
                    }
                }
            }

            function deleteAccount() {
                if (confirm('⚠️ WARNING: This will permanently delete your account and all data. This action cannot be undone!')) {
                    const password = prompt('Please enter your password to confirm account deletion:');
                    if (password) {
                        fetch('{{ route('profile.security.account.delete') }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ password })
                        })
                            .then(() => window.location.href = '/');
                    }
                }
            }
        </script>
    @endpush
@endsection