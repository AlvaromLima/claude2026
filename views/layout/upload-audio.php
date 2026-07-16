<?php include ('../partials/head.php'); ?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

        <div class="container-fluid">
            <div class="card shadow">
                <div class="card-header py-3">
                    <p class="text-primary m-0 fw-bold">Upload Audio de Anuncio</p>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card" id="TableSorterCard"></div>
        </div>

        <section class="text-start position-relative py-4 py-xl-5">
            <div class="card-body">

                <input type="file" id="arquivo" name="arquivo" accept=".gsm"/>
                <button onclick="uploadFile()">Enviar Arquivo</button>
            </div>

        </section>


<script>

let selectedFile;

document.getElementById('arquivo').addEventListener('change', function(event) {
  selectedFile = event.target.files[0];
  console.log(selectedFile) 
});

function uploadFile() {
  if (!selectedFile) {
    alert("Selecione um arquivo primeiro.");
    return;
  }

  const formData = new FormData();
  formData.append('arquivo', selectedFile);
  console.log(selectedFile);

  fetch('upload-audio-1.php', {
    method: 'POST',
    body: formData
    })
    .then(response => {
      if (!response.ok) {
          throw new Error('Erro na resposta: ' + response.status);
      }
      return response.json(); // Tenta interpretar a resposta como JSON
    })
    .then(result => {
      console.log(result.message); // Mostra a resposta do servidor
      alert(result.message);
    })
    .catch(error => {
      console.error('Erro ao enviar arquivo:', error);
      alert('Erro ao enviar arquivo: ' + error.message);
  });

}

</script>

<?php include('../partials/footer.php'); ?>
