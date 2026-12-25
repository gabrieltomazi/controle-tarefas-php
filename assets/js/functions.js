



$("#buttonName").on("click", () => {
  const nome = $("#inputName").val()
  let response = ajaxPost({
    oper: "testeAjax",
    nome,
  })
})


function ajaxPost(request) {
  $.ajax({
    dataType: "json",
    url: "API/seguranca.php",
    method: "POST",
    async: false,
    headers: null,
    cache: false,
    data: request
  });

};