$(document).ready(function () {

    $(document).on("submit", "#form-login", function (event) {
      event.preventDefault();
  
      $("#loading-circle").show(); // Mostrar spinner antes de enviar
  
      $.ajax({
        type: 'POST',
        url: 'php/login.php',
        data: $(this).serialize(),
        dataType: 'json', // Asegura que reconozca la respuesta como objeto JSON
        success: function(respuesta) {
          $("#loading-circle").hide(); // Oculta el spinner
  
          if (respuesta.success) {
            window.location.href = "/ProyectoCali/modulos/Principal.html";
          } else {
            $("#mensaje-error").text(respuesta.message);
          }
        },
        error: function(jqXHR, textStatus, errorThrown) {
          $("#loading-circle").hide();
          console.error("Error en la petición AJAX:", textStatus, errorThrown);
          $("#mensaje-error").text("Error en el servidor. Intenta más tarde.");
        }
      });
    });
  
  });
  