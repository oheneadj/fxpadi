@extends('layouts.app')

@section('title', 'Team')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Settings Sidebar -->
        @include('partials.settings-sidebar')

        <!-- Main Content -->
        <div class="flex-1">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Team Members</h2>
                    <p class="text-sm text-gray-500">Manage your team members and their permissions.</p>
                </div>
                <button onclick="togglePopup('inviteModal')"
                    class="px-4 py-2 bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-lg shadow-glow transition-all">
                    <i class="fa-solid fa-plus mr-2"></i> Invite Member
                </button>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="px-6 py-4 font-medium">Member</th>
                            <th class="px-6 py-4 font-medium">Role</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @foreach($team->members as $member)
                            <tr class="group hover:bg-gray-50">
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <img src="{{ $member->avatar ? Storage::url($member->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($member->name) . '&background=random' }}"
                                        class="w-8 h-8 rounded-full object-cover">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $member->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $member->email }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ ucfirst($member->pivot->role) }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full 
                                                            {{ $member->pivot->status === 'active' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' }}">
                                        {{ ucfirst($member->pivot->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($team->owner_id !== $member->id)
                                            <form method="POST" action="{{ route('profile.team.destroy', $member->id) }}"
                                                onsubmit="return confirm('Are you sure you want to remove this member?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-500"
                                                    title="Remove Member">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @foreach($invitations as $invitation)
                            <tr class="group hover:bg-gray-50 bg-gray-50/50">
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 italic">Pending Invitation</p>
                                        <p class="text-xs text-gray-500">{{ $invitation->email }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ ucfirst($invitation->role) }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 bg-blue-50 text-blue-600 text-xs font-semibold rounded-full">Invited</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                    <button onclick="togglePopup('editInvitationModal{{ $invitation->id }}')" class="text-gray-400 hover:text-primary" title="Edit Invitation">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="POST" action="{{ route('profile.team.invitation.destroy', $invitation->id) }}" 
                                        onsubmit="return confirm('Are you sure you want to cancel this invitation?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-500" title="Cancel Invitation">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Edit Invitation Modal -->
                                <div id="editInvitationModal{{ $invitation->id }}" class="hidden fixed inset-0 bg-gray-900/50 z-50 flex items-center justify-center popup-content">
                                    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all">
                                        <div class="flex items-center justify-between mb-6">
                                            <h3 class="text-lg font-bold text-gray-900">Edit Invitation</h3>
                                            <button onclick="togglePopup('editInvitationModal{{ $invitation->id }}')" class="text-gray-400 hover:text-gray-600">
                                                <i class="fa-solid fa-xmark text-xl"></i>
                                            </button>
                                        </div>
                                        <form method="POST" action="{{ route('profile.team.invitation.update', $invitation->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="space-y-5">
                                                <div class="space-y-2">
    <input type="email" placeholder="Email Address" name="email" value="{{ $invitation->email }}" required
        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
</div>
                                                <div class="space-y-2">
                                                    <select name="role"
                                                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                                                        <option value="viewer" {{ $invitation->role == 'viewer' ? 'selected' : '' }}>Viewer</option>
                                                        <option value="editor" {{ $invitation->role == 'editor' ? 'selected' : '' }}>Editor</option>
                                                        <option value="admin" {{ $invitation->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-end gap-3 mt-8">
                                                <button type="button" onclick="togglePopup('editInvitationModal{{ $invitation->id }}')"
                                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">Cancel</button>
                                                <button type="submit"
                                                    class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-light shadow-glow transition-all">Update Invitation</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Invite Member Modal -->
    <div id="inviteModal" class="hidden fixed inset-0 bg-gray-900/50 z-50 flex items-center justify-center popup-content">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Invite Team Member</h3>
                <button onclick="togglePopup('inviteModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('profile.team.invite') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                        <input type="email" name="email" placeholder="colleague@company.com" required value="{{ old('email') }}"
                            class="w-full px-4 py-2 bg-white border @error('email') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Role</label>
                        <select name="role"
                            class="w-full px-4 py-2 bg-white border @error('role') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            <option value="viewer" {{ old('role') == 'viewer' ? 'selected' : '' }}>Viewer</option>
                            <option value="editor" {{ old('role') == 'editor' ? 'selected' : '' }}>Editor</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-8">
                    <button type="button" onclick="togglePopup('inviteModal')"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-light shadow-glow transition-all">Send
                        Invite</button>
                </div>
            </form>
        </div>
    </div>
@endsection