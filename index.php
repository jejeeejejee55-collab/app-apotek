<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Aplikasi Apotek versi 2025">
	<meta name="author" content="Zahra R">
	<meta name="keywords" content="apotek, aplikasi apotek">

	<title>Aplikasi Apotek</title>

	<link href="asset/css/app.css" rel="stylesheet">
	
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center mt-4">
							<h1 class="h2">Selamat Datang!</h1>
							<p class="lead">
								Silahkan login
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-3">
								    <form method="POST" action="cek-login.php">
									<form>
										<div class="mb-3">
											<label class="form-label">Email</label>
											<input class="form-control form-control-lg" type="email" name="email" placeholder="Masukkan Email anda" />
										</div>
										<div class="mb-3">
											<label class="form-label">Password</label>
											<input class="form-control form-control-lg" type="password" name="password" placeholder="Masukkan password anda" />
										</div>
										<div>
											<!--<div class="form-check align-items-center">
												<input id="customControlInline" type="checkbox" class="form-check-input" value="remember-me" name="remember-me" checked>
												<label class="form-check-label text-small" for="customControlInline">Ingat password</label>
											</div>
											-->
											
										</div>
										<div class="d-grid gap-2 mt-3">
											<button type="submit" class="btn btn-lg btn-primary">
											<span data-feather="log-in"></span>Login
											</button>
										</div>
									</form>
								</div>
							</div>
						</div>
						<!--
						<div class="text-center mb-3">
							Don't have an account? <a href="pages-sign-up.html">Sign up</a>
						</div>
						-->
					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="asset/js/app.js"></script>

</body>

</html>