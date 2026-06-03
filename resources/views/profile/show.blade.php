@extends('layouts.app')

@section('title', 'Profil - BudgetCollab')

@section('content')
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('success') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Mon Profil</h1>

        <div class="grid md:grid-cols-3 gap-6">
            <div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-6 text-center">
                    <div class="relative mb-4">
                        <img src="{{ $user->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full mx-auto object-cover">
                        <button type="button" onclick="openModal('avatarModal')" class="absolute bottom-0 right-12 bg-white border-2 border-gray-300 rounded-full w-10 h-10 flex items-center justify-center hover:bg-gray-50">
                            <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                        </button>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-600">Membre depuis {{ $user->created_at->format('d M Y') }}</p>
                    <button type="button" onclick="openModal('avatarModal')" class="mt-4 w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 font-medium">Changer la photo</button>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">RÉSUMÉ DU COMPTE</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-gray-600 uppercase">Rôle</p>
                            <p class="font-semibold text-gray-900">{{ $user->isAdmin() ? 'Administrateur' : 'Utilisateur' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 uppercase">Abonnement</p>
                            <p class="font-semibold text-green-600">Premium Plan</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 uppercase">Membres du foyer</p>
                            <div class="flex -space-x-2 mt-2">
                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=user1" alt="User 1" class="w-8 h-8 rounded-full border-2 border-white">
                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=user2" alt="User 2" class="w-8 h-8 rounded-full border-2 border-white">
                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=user3" alt="User 3" class="w-8 h-8 rounded-full border-2 border-white">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">INFORMATIONS PERSONNELLES</h3>
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                        </div>
                        <button class="w-full bg-blue-950 text-white px-4 py-2 rounded-lg hover:bg-blue-900 font-medium">
                            Enregistrer les modifications
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">SECURITE</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Mot de passe</p>
                                <p class="text-xs text-gray-600">Utilisez un mot de passe fort et unique</p>
                            </div>
                            <button type="button" onclick="openModal('passwordModal')" class="text-blue-950 hover:underline text-sm font-medium">Modifier</button>
                        </div>
                    </div>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-red-900 mb-4">Zone de danger</h3>
                    <p class="text-sm text-red-800 mb-4">Une fois que vous demandez la suppression, votre compte est marqué en attente et vous êtes déconnecté.</p>
                    <form method="POST" action="{{ route('profile.delete') }}" onsubmit="return confirm('Confirmer la demande de suppression du compte ?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium">
                            Demander la suppression du compte
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="avatarModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Changer la photo</h3>
                <button onclick="closeModal('avatarModal')" class="text-gray-500">×</button>
            </div>
            <form method="POST" action="{{ route('profile.updateAvatar') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-2">Importer une photo depuis votre ordinateur</label>
                    <div class="mb-4 flex items-center gap-4 rounded-lg bg-gray-50 p-4">
                        <img id="avatarPreview" src="{{ $user->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="Aperçu de la photo" class="h-20 w-20 rounded-full object-cover border border-gray-200">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Aperçu</p>
                            <p class="text-xs text-gray-500">Choisissez une image sur votre laptop avant d'enregistrer.</p>
                        </div>
                    </div>
                    <input id="avatarInput" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,.gif,.bmp,image/*" required class="w-full px-4 py-2 border rounded-lg bg-white">
                    <p class="text-xs text-gray-500 mt-2">Formats acceptés : JPG, JPEG, PNG, WEBP, GIF, BMP. Taille max : 8 MB.</p>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('avatarModal')" class="px-4 py-2 border rounded-lg">Annuler</button>
                    <button class="px-4 py-2 bg-blue-950 text-white rounded-lg">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="passwordModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Modifier le mot de passe</h3>
                <button onclick="closeModal('passwordModal')" class="text-gray-500">×</button>
            </div>
            <form method="POST" action="{{ route('profile.updatePassword') }}" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-2">Mot de passe actuel</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Nouveau mot de passe</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Confirmer le nouveau mot de passe</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('passwordModal')" class="px-4 py-2 border rounded-lg">Annuler</button>
                    <button class="px-4 py-2 bg-blue-950 text-white rounded-lg">Modifier</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }

        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');

        if (avatarInput && avatarPreview) {
            avatarInput.addEventListener('change', function () {
                const [file] = this.files;

                if (file) {
                    avatarPreview.src = URL.createObjectURL(file);
                }
            });
        }
    </script>
@endsection
