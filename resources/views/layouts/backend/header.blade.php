<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
	<div class="layout-menu-toggle navbar-nav d-xl-none me-3">
		<a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
			<i class="bx bx-menu bx-sm"></i>
		</a>
	</div>

	<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
		<div class="navbar-nav align-items-center">
			<div class="nav-item d-flex align-items-center">
				<div class="d-none d-sm-block text-muted">
					<i class="fa-regular fa-calendar me-2 text-primary"></i>{{ Common::dateFormat(date('Y-m-d'), 'day, dd mmmm yyyy') }}
				</div>
				<div class="d-block d-sm-none fw-bold text-primary">
					<i class="ti ti-packages me-1"></i>{{ config('app.name') }}
				</div>
			</div>
		</div>

		<ul class="navbar-nav flex-row align-items-center ms-auto">
			<li class="nav-item navbar-dropdown dropdown-user dropdown">
				<a class="nav-link dropdown-toggle hide-arrow" href="#" data-bs-toggle="dropdown">
					<div class="avatar avatar-online">
						<img src="{{ $user->photo_url }}" alt="{{ $user->name }}" class="w-px-40 h-auto rounded-circle" />
					</div>
				</a>
				<ul class="dropdown-menu dropdown-menu-end">
					<li>
						<a class="dropdown-item" href="javascript:void(0);">
							<div class="d-flex">
								<div class="flex-shrink-0 me-3">
									<div class="avatar avatar-online">
										<img src="{{ $user->photo_url }}" alt="{{ $user->name }}" class="w-px-40 h-auto rounded-circle" />
									</div>
								</div>
								<div class="flex-grow-1">
									<span class="fw-semibold d-block">{{ $user->name }}</span>
									<small class="text-muted">{{ $user->role_name }}</small>
								</div>
							</div>
						</a>
					</li>
					<li>
						<div class="dropdown-divider"></div>
					</li>
					<li>
						<a class="dropdown-item text-danger" href="#"
							 onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
							<i class="bx bx-power-off me-2"></i>
							<span class="align-middle">Log Out</span>
						</a>
						<form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display:none;">
							@csrf
						</form>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</nav>
