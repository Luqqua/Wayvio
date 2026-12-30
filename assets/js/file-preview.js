/* <input type="file" data-wv-file-preview="id">: shows the chosen picture and its name in the element with this id */
(function () {
  'use strict';

  document.querySelectorAll('input[type="file"][data-wv-file-preview]').forEach(function (input) {
    var preview = document.getElementById(input.dataset.wvFilePreview);
    if (!preview) { return; }

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      preview.hidden = true;
      if (!file) { return; }
      var reader = new FileReader();
      reader.onload = function () {
        var picture = preview.querySelector('img') || document.createElement('img');
        picture.alt = preview.dataset.alt;
        picture.src = reader.result;
        preview.prepend(picture);
        preview.querySelector('span').textContent = file.name;
        preview.hidden = false;
      };
      reader.readAsDataURL(file);
    });
  });
})();
