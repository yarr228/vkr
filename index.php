<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>vkr</title>
</head>
<body>



	<form action="php/login.php" method="post">
		<input type="text" placeholder="Логин" name="login">
		<input type="text" placeholder="Пароль" name="password">
		<input type="text" placeholder="Повторить пароль" name="repeatpassword">
		<button type="submit">Вход</button>
	</form>

	<form action="php/register.php" method="post">
		<input type="text" placeholder="Логин" name="login">
		<input type="text" placeholder="Пароль" name="password">
		<button type="submit">Регистрация</button>		
	</form>

</body>
</html>