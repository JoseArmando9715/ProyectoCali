$(document).ready(function () {
    const dropArea = $('#drop-area');
    const fileInput = $('#fileElem');
  
    dropArea.on('click', function () {
      fileInput.click();
    });
  
    dropArea.on('dragover', function (e) {
      e.preventDefault();
      dropArea.css('background-color', '#eee');
    });
  
    dropArea.on('dragleave', function () {
      dropArea.css('background-color', '#f9fafb');
    });
  
    dropArea.on('drop', function (e) {
      e.preventDefault();
      dropArea.css('background-color', '#f9fafb');
      const files = e.originalEvent.dataTransfer.files;
      if (files.length) {
        alert(`Archivo seleccionado: ${files[0].name}`);
      }
    });
  
    fileInput.on('change', function () {
      const files = this.files;
      if (files.length) {
        alert(`Archivo cargado: ${files[0].name}`);
      }
    });
  });
  