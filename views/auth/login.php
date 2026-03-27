<?php
// views/auth/login.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Clínica - Login</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div id="loginScreen" class="screen active">
        <div class="login-container">
            <div class="login-form">
                <div class="logo-animation">
                    <div class="company-name">ERP Clínica Salud</div>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger" style="display: block; margin-bottom: 20px;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=login">
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required 
                               placeholder="ejemplo@clinica.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="••••••••">
                    </div>
                    
                    <button type="submit" class="login-btn">Iniciar Sesión</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>