<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Krish Villa</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-krish.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">

            <img src="{{ asset('images/logo-krish.png') }}"
                 alt="Krish Villa">

            <div class="brand-text">
                <div class="brand-name">KRISH</div>
                <div class="brand-location">VILLA UBUD</div>
            </div>

        </div>

        <div class="sidebar-divider"></div>

        <nav class="sidebar-menu">

    <p class="menu-label">OVERVIEW</p>

    <a href="{{ route('admin.dashboard') }}"
       class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard"></i>
        <span>Dashboard</span>
    </a>

    <p class="menu-label">PROPERTY MANAGEMENT</p>

    <a href="{{ route('admin.villa-profile.index') }}"
   class="menu-item {{ request()->routeIs('admin.villa-profile.*') ? 'active' : '' }}">

    <i data-lucide="house"></i>
    <span>Villa Profile</span>

    </a>

    <a href="{{ route('admin.room-types.index') }}"
   class="menu-item {{ request()->routeIs('admin.room-types.*') ? 'active' : '' }}">

    <i data-lucide="layers"></i>
    <span>Room Types</span>

</a>

    <a href="{{ route('admin.rooms.index') }}"
   class="menu-item {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">

    <i data-lucide="bed-double"></i>
    <span>Rooms</span>

</a>

    <a href="{{ route('admin.facilities.index') }}"
   class="menu-item {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">

    <i data-lucide="leaf"></i>
    <span>Facilities</span>

</a>

    <p class="menu-label">BOOKING MANAGEMENT</p>

    <a href="{{ route('admin.reservations.index') }}"
   class="menu-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">

    <i data-lucide="calendar-days"></i>
    <span>Reservations</span>

    <span class="menu-badge"
          id="sidebarReservationBadge"
          @if(($unreadReservationCount ?? 0) === 0) hidden @endif>
        {{ $unreadReservationCount ?? 0 }}
    </span>

</a>

    <a href="{{ route('admin.availability.index') }}"
   class="menu-item {{ request()->routeIs('admin.availability.*') ? 'active' : '' }}">

    <i data-lucide="calendar-days"></i>

    <span>Availability</span>

</a>

    <a href="{{ route('admin.guests.index') }}"
   class="menu-item {{ request()->routeIs('admin.guests.*') ? 'active' : '' }}">

    <i data-lucide="users"></i>

    <span>Guests</span>

</a>

   <a href="{{ route('admin.payments.index') }}"
   class="menu-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">

    <i data-lucide="wallet"></i>

    <span>Payments</span>

</a>

</nav>

        <div class="sidebar-bottom">

            <div class="sidebar-divider"></div>

            <a href="{{ route('home') }}"
               class="menu-item"
               target="_blank"
               rel="noopener noreferrer">

                <i data-lucide="external-link"></i>
                <span>View Website</span>

            </a>

            <form action="{{ route('admin.logout') }}"
                  method="POST">

                @csrf

                <button type="submit" class="menu-item logout-button">
                    <i data-lucide="log-out"></i>
                    <span>Sign Out</span>
                </button>

            </form>

        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <button type="button"
                        class="mobile-menu"
                        id="menuToggle"
                        aria-label="Toggle menu"
                        aria-expanded="false">

                    <i data-lucide="menu"></i>

                </button>

                <div class="breadcrumb">
                    Management
                    <span>/</span>
                    <strong>@yield('page', 'Dashboard')</strong>
                </div>

            </div>

            <div class="topbar-right">

                {{-- Reservation Notifications --}}

                <div class="topbar-notif" id="reservationNotifWrapper">

                    <button type="button"
                            class="topbar-notif-btn"
                            id="reservationNotifBtn"
                            aria-label="Reservation notifications"
                            aria-expanded="false"
                            aria-controls="reservationNotifDropdown">

                        <i data-lucide="bell"></i>

                        <span class="topbar-notif-badge"
                              id="topbarReservationBadge"
                              @if(($unreadReservationCount ?? 0) === 0) hidden @endif>
                            {{ $unreadReservationCount ?? 0 }}
                        </span>

                    </button>

                    <div class="topbar-notif-dropdown"
                         id="reservationNotifDropdown"
                         hidden>

                        <div class="topbar-notif-header">

                            <div>
                                <strong>New Reservations</strong>
                                <small id="topbarNotifSubtitle">
                                    {{ ($unreadReservationCount ?? 0) > 0
                                        ? ($unreadReservationCount . ' unread booking' . ($unreadReservationCount === 1 ? '' : 's'))
                                        : 'All caught up' }}
                                </small>
                            </div>

                            <form action="{{ route('admin.notifications.reservations.read-all') }}"
                                  method="POST"
                                  id="markAllNotificationsForm"
                                  @if(($unreadReservationCount ?? 0) === 0) hidden @endif>
                                @csrf
                                <button type="submit" class="topbar-notif-clear">
                                    Mark all read
                                </button>
                            </form>

                        </div>

                        <div class="topbar-notif-list" id="topbarNotifList">

                            @forelse($unreadHeaderReservations ?? collect() as $notifReservation)

                                <a href="{{ route('admin.reservations.show', $notifReservation) }}"
                                   class="topbar-notif-item">

                                    <div class="topbar-notif-dot"></div>

                                    <div class="topbar-notif-body">

                                        <strong>
                                            {{ $notifReservation->guest?->full_name ?? 'Guest' }}
                                            <span>{{ $notifReservation->booking_code }}</span>
                                        </strong>

                                        <p>
                                            Room {{ $notifReservation->room?->room_name ?? '-' }}
                                            &middot;
                                            {{ $notifReservation->check_in?->format('d M') }}
                                            &ndash;
                                            {{ $notifReservation->check_out?->format('d M Y') }}
                                        </p>

                                        <small>
                                            {{ $notifReservation->created_at?->diffForHumans() }}
                                        </small>

                                    </div>

                                </a>

                            @empty

                                <div class="topbar-notif-empty">
                                    <i data-lucide="bell-off"></i>
                                    <span>No new reservation notifications</span>
                                </div>

                            @endforelse

                        </div>

                        <a href="{{ route('admin.reservations.index') }}"
                           class="topbar-notif-footer">
                            View All Reservations
                            <i data-lucide="arrow-right"></i>
                        </a>

                    </div>

                </div>

                <div class="admin-profile">

                    <div class="profile-avatar">
                        <i data-lucide="user-round"></i>
                    </div>

                    <div class="profile-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Administrator</small>
                    </div>

                </div>

            </div>

        </header>


        <!-- PAGE CONTENT -->

        <div class="page-content">

            @yield('content')

        </div>


        <!-- FOOTER -->

        <footer class="admin-footer">

            <span>
                &copy; {{ date('Y') }} Krish Villa Ubud.
            </span>

            <span>Property Management System</span>

        </footer>

    </main>

</div>

{{-- Live New Reservation Toast --}}

<div class="admin-toast" id="reservationToast" role="status" aria-live="polite" hidden>

    <div class="admin-toast-icon">
        <i data-lucide="bell-ring"></i>
    </div>

    <div class="admin-toast-body">
        <strong>New Reservation Received</strong>
        <p id="reservationToastText"></p>
    </div>

    <a href="{{ route('admin.reservations.index') }}"
       id="reservationToastLink"
       class="admin-toast-btn">
        View
    </a>

    <button type="button"
            id="reservationToastClose"
            class="admin-toast-close"
            aria-label="Dismiss notification">
        <i data-lucide="x"></i>
    </button>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (window.lucide) {
            lucide.createIcons();
        }

        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        menuToggle.addEventListener('click', function () {

            const isOpen = sidebar.classList.toggle('open');

            menuToggle.setAttribute(
                'aria-expanded',
                String(isOpen)
            );

        });

        // Reservation Notification Dropdown & Live Polling

        const notifWrapper = document.getElementById('reservationNotifWrapper');
        const notifBtn = document.getElementById('reservationNotifBtn');
        const notifDropdown = document.getElementById('reservationNotifDropdown');
        const topbarBadge = document.getElementById('topbarReservationBadge');
        const sidebarBadge = document.getElementById('sidebarReservationBadge');
        const notifSubtitle = document.getElementById('topbarNotifSubtitle');
        const notifList = document.getElementById('topbarNotifList');
        const markAllForm = document.getElementById('markAllNotificationsForm');
        const toast = document.getElementById('reservationToast');
        const toastText = document.getElementById('reservationToastText');
        const toastLink = document.getElementById('reservationToastLink');
        const toastClose = document.getElementById('reservationToastClose');

        if (notifBtn && notifDropdown) {

            notifBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                const isHidden = notifDropdown.hidden;
                notifDropdown.hidden = !isHidden;
                notifBtn.setAttribute('aria-expanded', String(isHidden));
            });

            document.addEventListener('click', function (event) {
                if (notifWrapper && !notifWrapper.contains(event.target)) {
                    notifDropdown.hidden = true;
                    notifBtn.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !notifDropdown.hidden) {
                    notifDropdown.hidden = true;
                    notifBtn.setAttribute('aria-expanded', 'false');
                    notifBtn.focus();
                }
            });

        }

        toastClose?.addEventListener('click', function () {
            toast.hidden = true;
        });

        let knownIds = new Set(@json($unreadHeaderReservations?->pluck('id')->values() ?? []));
        const pollUrl = @json(route('admin.notifications.reservations.poll'));

        function renderNotificationList(items) {
            if (!notifList) return;

            notifList.innerHTML = '';

            if (!items.length) {
                const empty = document.createElement('div');
                empty.className = 'topbar-notif-empty';
                empty.innerHTML = '<i data-lucide="bell-off"></i><span>No new reservation notifications</span>';
                notifList.appendChild(empty);

                if (window.lucide) {
                    lucide.createIcons();
                }
                return;
            }

            items.forEach(function (item) {
                const link = document.createElement('a');
                link.href = item.url;
                link.className = 'topbar-notif-item';

                const dot = document.createElement('div');
                dot.className = 'topbar-notif-dot';

                const body = document.createElement('div');
                body.className = 'topbar-notif-body';

                const title = document.createElement('strong');
                title.textContent = item.guest_name + ' ';

                const code = document.createElement('span');
                code.textContent = item.booking_code;
                title.appendChild(code);

                const details = document.createElement('p');
                details.textContent = 'Room ' + item.room_name + ' · ' + item.check_in + ' – ' + item.check_out;

                const time = document.createElement('small');
                time.textContent = item.created_human || '';

                body.appendChild(title);
                body.appendChild(details);
                body.appendChild(time);

                link.appendChild(dot);
                link.appendChild(body);
                notifList.appendChild(link);
            });
        }

        async function pollNotifications() {
            try {
                const response = await fetch(pollUrl, {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store'
                });

                if (!response.ok) return;

                const data = await response.json();
                const count = Number(data.count || 0);
                const items = Array.isArray(data.items) ? data.items : [];

                if (topbarBadge) {
                    topbarBadge.textContent = String(count);
                    topbarBadge.hidden = count === 0;
                }

                if (sidebarBadge) {
                    sidebarBadge.textContent = String(count);
                    sidebarBadge.hidden = count === 0;
                }

                if (notifSubtitle) {
                    notifSubtitle.textContent = count > 0
                        ? count + ' unread booking' + (count === 1 ? '' : 's')
                        : 'All caught up';
                }

                if (markAllForm) {
                    markAllForm.hidden = count === 0;
                }

                renderNotificationList(items);

                const newestItem = items.find((item) => !knownIds.has(item.id));

                if (newestItem && toast && toastText && toastLink) {
                    toastText.textContent = newestItem.guest_name + ' (' + newestItem.booking_code + ') · Room ' + newestItem.room_name;
                    toastLink.href = newestItem.url;
                    toast.hidden = false;

                    if (window.lucide) {
                        lucide.createIcons();
                    }
                }

                knownIds = new Set(items.map((item) => item.id));
            } catch (error) {
                // Ignore transient polling failures
            }
        }

        setInterval(pollNotifications, 15000);

    });
</script>

</body>
</html>
