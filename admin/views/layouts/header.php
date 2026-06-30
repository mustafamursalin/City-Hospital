

<!DOCTYPE html>
<html lang="zxx">
    <head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Links Of CSS File -->
		<link rel="stylesheet" href="assets/css/sidebar-menu.css">
		<link rel="stylesheet" href="assets/css/simplebar.css">
		<link rel="stylesheet" href="assets/css/apexcharts.css">
		<link rel="stylesheet" href="assets/css/prism.css">
		<link rel="stylesheet" href="assets/css/rangeslider.css">
        <link rel="stylesheet" href="assets/css/quill.snow.css">
        <link rel="stylesheet" href="assets/css/google-icon.css">
        <link rel="stylesheet" href="assets/css/remixicon.css">
        <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
        <link rel="stylesheet" href="assets/css/fullcalendar.main.css">
        <link rel="stylesheet" href="assets/css/jsvectormap.min.css">
        <link rel="stylesheet" href="assets/css/lightpick.css">
		<link rel="stylesheet" href="assets/css/style.css">
		<!-- Font Awesome -->
  		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
		<!-- Ionicons -->
  		<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  		<!-- Tempusdominus Bootstrap 4 -->
  		<link rel="stylesheet" href="<?= BASE_URL_ADMIN; ?>assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
		<!-- Favicon -->
		<link rel="icon" type="image/png" href="assets/images/favicon.png">
		<!-- Title -->
		<title>City Hospital</title>
    </head>
    <body class="boxed-size">
		<!-- Start Main Content Area -->
    	<div class="container-fluid">
			<div class="main-content d-flex flex-column">
				<!-- Start Header Area -->
				<header class="header-area bg-white mb-4 rounded-bottom-15" id="header-area">
					<div class="row align-items-center">
						<div class="col-lg-4 col-sm-6">
							<div class="left-header-content">
								<ul class="d-flex align-items-center ps-0 mb-0 list-unstyled justify-content-center justify-content-sm-start">
									<li>
										<button class="header-burger-menu bg-transparent p-0 border-0" id="header-burger-menu">
											<span class="material-symbols-outlined">menu</span>
										</button>
									</li>
									<li>
										<form class="src-form position-relative">
											<input type="text" class="form-control" placeholder="Search here.....">
											<button type="submit" class="src-btn position-absolute top-50 end-0 translate-middle-y bg-transparent p-0 border-0">
												<span class="material-symbols-outlined">search</span>
											</button>
										</form>
									</li>
									<li>
										<div class="dropdown notifications apps">
											<button class="btn btn-secondary border-0 p-0 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
												<span class="material-symbols-outlined">apps</span>
											</button>
											<div class="dropdown-menu dropdown-lg p-0 border-0 py-4 px-3 max-h-312" data-simplebar>
												<div class="notification-menu d-flex flex-wrap justify-content-between gap-4">
													<a href="https://www.figma.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/figma.svg" class="wh-25" alt="united-states">
														<span>Figma</span>
													</a>
													<a href="https://www.dribbble.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/dribbble.svg" class="wh-25" alt="united-states">
														<span>Dribbble</span>
													</a>
													<a href="https://www.spotify.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/spotify.svg" class="wh-25" alt="united-states">
														<span>Spotify</span>
													</a>
													<a href="https://www.github.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/github.svg" class="wh-25" alt="united-states">
														<span>Github</span>
													</a>
													<a href="https://www.google.com/drive/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/gdrive.svg" class="wh-25" alt="united-states">
														<span>GDrive</span>
													</a>
													<a href="https://www.trello.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/trello.svg" class="wh-25" alt="united-states">
														<span>Trello</span>
													</a>
													<a href="https://www.slak.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/slak.svg" class="wh-25" alt="united-states">
														<span>Slak</span>
													</a>
													<a href="https://www.pinterest.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/pinterest.svg" class="wh-25" alt="united-states">
														<span>Pinterest</span>
													</a>
													<a href="https://www.facebook.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/facebook.svg" class="wh-25" alt="united-states">
														<span>Facebook</span>
													</a>
													<a href="https://www.linkedin.com/" target="_blank" class="dropdown-item p-0 text-center">
														<img src="assets/images/linkedin.svg" class="wh-25" alt="united-states">
														<span>Linkedin</span>
													</a>
												</div>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>

						<div class="col-lg-8 col-sm-6">
							<div class="right-header-content mt-2 mt-sm-0">
								<ul class="d-flex align-items-center justify-content-center justify-content-sm-end ps-0 mb-0 list-unstyled">
									<li class="header-right-item">
										<div class="light-dark">
											<button class="switch-toggle settings-btn dark-btn p-0 bg-transparent border-0" id="switch-toggle">
												<span class="dark"><i class="material-symbols-outlined">light_mode</i></span> 
												<span class="light"><i class="material-symbols-outlined">dark_mode</i></span>
											</button>
										</div>
									</li>
									<li class="header-right-item">
										<div class="dropdown notifications language">
											<button class="btn btn-secondary dropdown-toggle border-0 p-0 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
												<span class="material-symbols-outlined">translate</span>
											</button>
											<div class="dropdown-menu dropdown-lg p-0 border-0 dropdown-menu-end">
												<span class="fw-semibold fs-15 text-secondary title">Choose Language</span>
												<div class="max-h-275" data-simplebar>
													<div class="notification-menu">
														<a href="javascript:void(0);" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<img src="assets/images/usa.svg" class="wh-30 rounded-circle" alt="united-states">
																</div>
																<div class="flex-grow-1 ms-2">
																	<span class="text-secondary fw-medium fs-14">English</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu">
														<a href="javascript:void(0);" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<img src="assets/images/canada.svg" class="wh-30 rounded-circle" alt="spain">
																</div>
																<div class="flex-grow-1 ms-2">
																	<span class="text-secondary fw-medium fs-14">Canada</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu">
														<a href="javascript:void(0);" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<img src="assets/images/germany.svg" class="wh-30 rounded-circle" alt="spain">
																</div>
																<div class="flex-grow-1 ms-2">
																	<span class="text-secondary fw-medium fs-14">Germany</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu">
														<a href="javascript:void(0);" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<img src="assets/images/portugal.svg" class="wh-30 rounded-circle" alt="portugal">
																</div>
																<div class="flex-grow-1 ms-2">
																	<span class="text-secondary fw-medium fs-14">Portugal</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu mb-0">
														<a href="javascript:void(0);" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<img src="assets/images/spain.svg" class="wh-30 rounded-circle" alt="spain">
																</div>
																<div class="flex-grow-1 ms-2">
																	<span class="text-secondary fw-medium fs-14">Spain</span>
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
										</div>
									</li>
									<li class="header-right-item">
										<button class="fullscreen-btn bg-transparent p-0 border-0" id="fullscreen-button">
											<i class="material-symbols-outlined text-body">fullscreen</i>
										</button>
									</li>
									<li class="header-right-item">
										<div class="dropdown notifications noti">
											<button class="btn btn-secondary border-0 p-0 position-relative badge" type="button" data-bs-toggle="dropdown" aria-expanded="false">
												<span class="material-symbols-outlined">notifications</span>
											</button>
											<div class="dropdown-menu dropdown-lg p-0 border-0 p-0 dropdown-menu-end">
												<div class="d-flex justify-content-between align-items-center title">
													<span class="fw-semibold fs-15 text-secondary">Notifications <span class="fw-normal text-body fs-14">(03)</span></span>
													<button class="p-0 m-0 bg-transparent border-0 fs-14 text-primary">Clear All</button>
												</div> 

												<div class="max-h-217" data-simplebar>
													<div class="notification-menu">
														<a href="notification.html" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<i class="material-symbols-outlined text-primary">sms</i>
																</div>
																<div class="flex-grow-1 ms-3">
																	<p>You have requested to <span class="fw-semibold">withdrawal</span></p>
																	<span class="fs-13">2 hrs ago</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu unseen">
														<a href="notification.html" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<i class="material-symbols-outlined text-info">person</i>
																</div>
																<div class="flex-grow-1 ms-3">
																	<p>A new user added in Trezo</p>
																	<span class="fs-13">3 hrs ago</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu">
														<a href="notification.html" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<i class="material-symbols-outlined text-success">mark_email_unread</i>
																</div>
																<div class="flex-grow-1 ms-3">
																	<p>You have requested to <span class="fw-semibold">withdrawal</span></p>
																	<span class="fs-13">1 day ago</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu">
														<a href="notification.html" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<i class="material-symbols-outlined text-primary">sms</i>
																</div>
																<div class="flex-grow-1 ms-3">
																	<p>You have requested to <span class="fw-semibold">withdrawal</span></p>
																	<span class="fs-13">2 hrs ago</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu unseen">
														<a href="notification.html" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<i class="material-symbols-outlined text-info">person</i>
																</div>
																<div class="flex-grow-1 ms-3">
																	<p>A new user added in Trezo</p>
																	<span class="fs-13">3 hrs ago</span>
																</div>
															</div>
														</a>
													</div>
													<div class="notification-menu">
														<a href="notification.html" class="dropdown-item">
															<div class="d-flex align-items-center">
																<div class="flex-shrink-0">
																	<i class="material-symbols-outlined text-success">mark_email_unread</i>
																</div>
																<div class="flex-grow-1 ms-3">
																	<p>You have requested to <span class="fw-semibold">withdrawal</span></p>
																	<span class="fs-13">1 day ago</span>
																</div>
															</div>
														</a>
													</div>
												</div>

												<a href="notification.html" class="dropdown-item text-center text-primary d-block view-all fw-medium rounded-bottom-3">
													<span>See All Notifications </span>
												</a>
											</div>
										</div>
									</li>
									<li class="header-right-item">
										<div class="dropdown admin-profile">
											<div class="d-xxl-flex align-items-center bg-transparent border-0 text-start p-0 cursor dropdown-toggle" data-bs-toggle="dropdown">
												<div class="flex-shrink-0">

												<!-- User Avater -->
												<?php
												// Get user image from session, fallback to default
												$user_image = $_SESSION['user_image'] ?? 'default-avatar.png';
												?>
												<img class="rounded-circle wh-40 administrator" 
													src="assets/uploads/users/<?= $user_image ?>" 
													alt="admin"
													onerror="this.src='assets/images/default-avatar.png';">

												</div>
												<div class="flex-grow-1 ms-2">
													<div class="d-flex align-items-center justify-content-between">
														<div class="d-none d-xxl-block">
															<div class="d-flex align-content-center">
																<h3><?= $_SESSION['user_name'] ?? 'Guest' ?></h3>
															</div>
														</div>
													</div>
												</div>
											</div>

											<div class="dropdown-menu border-0 bg-white dropdown-menu-end">
												<!-- User Info -->
												<div class="d-flex align-items-center info">
													<div class="flex-shrink-0">

													<!-- User Avater -->
													<?php
													// Get user image from session, fallback to default
													$user_image = $_SESSION['user_image'] ?? 'default-avatar.png';
													?>
													<img class="rounded-circle wh-40 administrator" 
														src="assets/uploads/users/<?= $user_image ?>" 
														alt="admin"
														onerror="this.src='assets/images/default-avatar.png';">

													</div>
													<div class="flex-grow-1 ms-2">
														<h3 class="fw-medium"><?= $_SESSION['user_name'] ?? 'Guest' ?></h3>
														<span class="fs-12"><?= getUserRoleName() ?></span>
													</div>
												</div>

												<ul class="admin-link ps-0 mb-0 list-unstyled">
													<li>
														<a class="dropdown-item admin-item-link d-flex align-items-center text-body" href="my-profile">
															<i class="material-symbols-outlined">account_circle</i>
															<span class="ms-2">My Profile</span>
														</a>
													</li>
													<li>
														<a class="dropdown-item admin-item-link d-flex align-items-center text-body" href="settings">
															<i class="material-symbols-outlined">settings</i>
															<span class="ms-2">Settings</span>
														</a>
													</li>
												</ul>

												<hr class="my-2">

												<ul class="admin-link ps-0 mb-0 list-unstyled">
													<li>
														<a class="dropdown-item admin-item-link d-flex align-items-center text-body" href="logout" onclick="return confirm('Are you sure you want to logout?')">
															<i class="material-symbols-outlined">logout</i>
															<span class="ms-2">Logout</span>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</header>
				<!-- End Header Area -->