// Ce script met en surbrillance le bon lien du menu
// selon la page actuellement ouverte.
(function ($) {
  $(function () {
    // Récupère le nom de la page courante, par exemple "about.html"
    const page = window.location.pathname.split('/').pop() || 'index.html';

    // Retire la classe active de tous les liens du menu
    $('.main-menu a').removeClass('active');

    // Ajoute la classe active au lien correspondant à la page actuelle
    $('.main-menu a[href="' + page + '"]').addClass('active');
  });
})(jQuery);
