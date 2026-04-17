<?php
$pageTitle = "Contato - Leacide Moura";
include("includes/header.php");
?>

<section class="pagina">

<div class="container contato-container">

<h2 class="titulo-contato">Contato</h2>

<div class="contato-grid">

<!-- FORMULÁRIO -->

<form class="form-contato">

<div class="form-linha">

<input type="text" placeholder="Seu Nome" required>

<input type="email" placeholder="Seu Email" required>

</div>

<textarea placeholder="Sua Mensagem" rows="6" required></textarea>

<button type="submit" class="btn-enviar">
Enviar Mensagem
</button>

</form>


<!-- REDES SOCIAIS -->

<div class="redes-sociais">

<h3>Conecte-se com a autora</h3>

<div class="social-links">

<a href="https://instagram.com/SEU_INSTAGRAM" target="_blank" class="instagram">
<i class="fab fa-instagram"></i>
</a>

<a href="https://facebook.com/SEU_FACEBOOK" target="_blank" class="facebook">
<i class="fab fa-facebook"></i>
</a>

<a href="https://linkedin.com/in/SEU_LINKEDIN" target="_blank" class="linkedin">
<i class="fab fa-linkedin"></i>
</a>

<a href="https://wa.me/5596999999999" target="_blank" class="whatsapp">
<i class="fab fa-whatsapp"></i>
</a>

</div>

</div>

</div>

</div>

</section>

<?php include("includes/footer.php"); ?>