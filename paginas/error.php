<div class="main">
    <div class="content">
        <div class="error-message">
            <h2>Error al iniciar la prueba</h2>
            <?php
            if (isset($_SESSION['error_message'])) {
                echo "<p>" . $_SESSION['error_message'] . "</p>";
                unset($_SESSION['error_message']);
            } else {
                echo "<p>No hay suficientes preguntas disponibles para iniciar la prueba. Esto puede deberse a que:</p>";
                echo "<ul>";
                echo "<li>No hay suficientes preguntas verbales o lógicas para completar la prueba.</li>";
                echo "<li>El número total de preguntas disponibles es menor que el requerido para la prueba.</li>";
                echo "</ul>";
                echo "<p>Por favor, contacte al administrador para que añada más preguntas o ajuste la configuración de la prueba.</p>";
            }
            ?>
            <div class="buttons">
                <a href="<?php echo SITEURL; ?>index.php?page=sesion_fin">
                    <button type="button" class="btn-continue">Continuar</button>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .error-message {
        text-align: center;
        padding: 20px;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        border-radius: 5px;
        margin: 20px auto;
        max-width: 600px;
    }
    .error-message h2 {
        color: #721c24;
    }
    .error-message p, .error-message ul {
        color: #721c24;
        text-align: left;
    }
    .buttons {
        margin-top: 20px;
    }
    .btn-continue {
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }
    .btn-continue:hover {
        background-color: #0056b3;
    }
</style>