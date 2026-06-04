<?php
// Asegúrate de que esta ruta sea correcta
$footerCssPath = '/assets/css/footer.css';
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $footerCssPath; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

<footer id="contact">
    <div class="container">
        <h2 class="section-heading">CONTACTOS</h2>
        <div class="contact-info">
            <div class="contact-item">
                <i class="fab fa-whatsapp"></i>
                <p>61190061 - 73273868</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-phone-square"></i>
                <p>+2444423</p>
            </div>
            <div class="contact-item">
                <i class="far fa-envelope"></i>
                <p>info@ureal.edu.bo</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <p>Capitán Ravelo 2329, La Paz</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>UREAL &copy; <?php echo $currentYear; ?>. Todos los derechos reservados.</p>
            <p>Creado por: <a href="#" title="Yamil Alarcon R.">Yamil Alarcon R.</a></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="assets/js/script.min.js"></script>

</body>
</html>