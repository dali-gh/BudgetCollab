<div class="relative">

    <!-- Button -->
    <button onclick="toggleUserNotif()" class="relative text-gray-600 hover:text-gray-900">

        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/>
        </svg>

        <!-- badge if pending -->
        @if($user->status === 'pending')
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-yellow-500 rounded-full"></span>
        @endif

        @if($user->status === 'active')
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-green-500 rounded-full"></span>
        @endif
    </button>

    <!-- Dropdown -->
    <div id="userNotifBox"
         class="hidden absolute right-0 mt-2 w-72 bg-white shadow-lg rounded-lg border z-50">

        <div class="p-3 border-b font-semibold">
            Account Status
        </div>

        <div class="p-3 text-sm text-gray-700">

            @if($user->status === 'pending')
                ⏳ Votre compte est en attente de validation par l’administrateur.
            @elseif($user->status === 'active')
                ✅ Votre compte est activé. Bienvenue !
            @else
                ❌ Statut inconnu
            @endif

        </div>
    </div>
</div>
