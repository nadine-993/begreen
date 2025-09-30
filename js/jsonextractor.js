
let dropdown = $('#Glcode');

dropdown.empty();

dropdown.append('<option selected="true" disabled>Choose GLCode</option>');
dropdown.prop('selectedIndex', 0);
$.getJSON(glfile, function (data){

  $.each(data, function (key, entry) {
    dropdown.append($('<option></option>').attr('value', entry.GLCode).text(entry.GLCode));
  })
});