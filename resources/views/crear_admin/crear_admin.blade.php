<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Crear Administrador </title>
    <link rel="stylesheet" href="{{ asset('assets/css/BOSS.css') }}">
</head></html>

<style>
    
    /* BOSS.css - Estilos para el formulario de creación de administrador */

    /* Variables de colores */
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --success-color: #27ae60;
        --warning-color: #f39c12;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
        --text-color: #333;
        --border-color: #ddd;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    /* Reset y estilos base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: var(--text-color);
        background-color: bisqu;
        min-height: 100vh;
    }

    /* Header */
    .header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow);
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.1);
        z-index: 1;
    }

    .header h1 {
        font-size: 1.5rem;
        font-weight: 600;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 2;
    }

    .logo {
        height: 80px;
        width: auto;
        border-radius: 8px;
        box-shadow: var(--shadow);
        position: relative;
        z-index: 2;
        transition: var(--transition);
    }

    .logo:hover {
        transform: scale(1.05);
    }

    /* Contenedor principal */
    .contenedor {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    /* Tarjeta de bienvenida */
    .bienvenida {
        background: white;
        border-radius: 15px;
        box-shadow: var(--shadow);
        overflow: hidden;
        max-width: 600px;
        margin: 0 auto;
        transition: var(--transition);
    }

    .bienvenida:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .txt {
        padding: 2.5rem;
    }

    .txt h2 {
        color: var(--primary-color);
        text-align: center;
        margin-bottom: 2rem;
        font-size: 2rem;
        font-weight: 700;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .txt h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(to right, var(--secondary-color), var(--accent-color));
        border-radius: 2px;
    }

    /* Alertas */
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-weight: 500;
        position: relative;
        animation: slideIn 0.5s ease;
    }

    .alert-success {
        background-color: rgba(39, 174, 96, 0.1);
        border: 2px solid var(--success-color);
        color: var(--success-color);
    }

    .alert-danger {
        background-color: rgba(231, 76, 60, 0.1);
        border: 2px solid var(--accent-color);
        color: var(--accent-color);
    }

    .alert-danger ul {
        list-style: none;
        margin-top: 0.5rem;
    }

    .alert-danger li {
        margin: 0.25rem 0;
        padding-left: 1rem;
        position: relative;
    }

    .alert-danger li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--accent-color);
    }

    /* Formulario */
    #crearAdminForm {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
        font-size: 0.95rem;
        transition: var(--transition);
    }

    .form-group input {
        padding: 0.75rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 1rem;
        transition: var(--transition);
        background-color: #f8f9fa;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--secondary-color);
        background-color: white;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        transform: translateY(-2px);
    }

    .form-group input:valid {
        border-color: var(--success-color);
    }

    /* Errores */
    .error {
        color: var(--accent-color);
        font-size: 0.875rem;
        margin-top: 0.25rem;
        font-weight: 500;
        animation: shake 0.5s ease;
    }

    /* Botón */
    button[type="submit"] {
        background: linear-gradient(rgb(94, 5, 5),rgba(94, 5, 5, 0.615));        
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        margin-top: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    button[type="submit"]::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: var(--transition);
    }

    button[type="submit"]:hover::before {
        left: 100%;
    }

    button[type="submit"]:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px (rgb(94, 5, 5),rgba(94, 5, 5, 0.615));
    }

    button[type="submit"]:active {
        transform: translateY(-1px);
    }

    /* Animaciones */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
            padding: 1rem;
        }
        
        .header h1 {
            font-size: 1.25rem;
        }
        
        .logo {
            height: 60px;
        }
        
        .txt {
            padding: 1.5rem;
        }
        
        .txt h2 {
            font-size: 1.75rem;
        }
        
        .contenedor {
            margin: 1rem auto;
        }
    }

    @media (max-width: 480px) {
        .txt {
            padding: 1rem;
        }
        
        .txt h2 {
            font-size: 1.5rem;
        }
        
        .form-group input {
            padding: 0.625rem 0.875rem;
        }
        
        button[type="submit"] {
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
        }
    }

    /* Efectos de carga para inputs */
    .form-group input:not(:placeholder-shown) {
        background-color: rgba(52, 152, 219, 0.05);
    }

    /* Placeholder styling */
    .form-group input::placeholder {
        color: #95a5a6;
        opacity: 0.7;
        }
</style>
    <body>

        <main class="contenedor">
        <div class="bienvenida" id="inicio">
            
            <!--MENSAJE DE BIENVENIDA-->
            <section class="txt">
            <h2>Crear Administrador</h2>

                <!-- Mensajes de éxito y error -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario de creación de administrador -->
                <form id="crearAdminForm" action="{{ route('crear.admin.save') }}" method="POST"> <!-- Es uno de los metodos de HTTP mas utilizados para enviar datos a un servidor con el fin de crear o actualizar un recurso -->

                    @csrf <!-- Directiva de Laravel que genera un token CSRF para protección contra ataques -->

                    <div class="form-group">
                        <label for="nombre"> Nombre: </label> 
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required> 
                        <!-- Se utiliza en los formularios HTML para crear campos de entrada de datos, como texto, contraseñas, checkboxes, radios, archivos, etc-->
                        <!-- Mantiene el valor anterior si hubo error -->

                        <!-- Bloque para mostrar error -->
                        @error('nombre') <!-- Si existe error para el campo 'nombre' -->
                            <span class="error">{{ $message }}</span>  <!-- Muestra el mensaje de error -->
                        @enderror  <!-- Fin del bloque error -->
                        
                    </div>

                    <div class="form-group">
                        <label for="cargo">Cargo:</label>
                        <input type="text" id="cargo" name="cargo" value="{{ old('cargo') }}" required>

                        @error('cargo')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    
                    </div>

                    <div class="form-group">

                        <label for="email">Correo Electrónico:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" required>

                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group">
            
                        <label for="password_confirmation">Confirmar Contraseña:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>

                    </div>

                    <button type="submit">Crear Admin</button>
                </form>
                            </section>
         </div>
</main>

    </body>
</html>                