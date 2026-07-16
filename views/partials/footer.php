            <footer>
                <p>Todos os direitos reservados a ITS</p>
            </footer>

        </div>
    </div>
    
    <!-- Modal Troca Senha -->
    <div class="modal fade" id="modalTrocaSenha" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Trocar Senha</h5>
                    <button type="button" class="btn-close" data-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="form-group mb-3 position-relative">
                        <label>Nova senha</label>
                        <input type="password"
                            id="nova_senha"
                            class="form-control pr-5"
                            placeholder="Digite a nova senha"
                            pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                            title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                            required>

                        <span class="eye-inside"
                            onclick="toggleSenhaModal('nova_senha', this)">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>

                    <div class="form-group mb-3 position-relative">
                        <label>Confirmar nova senha</label>
                        <input type="password"
                            id="confirma_senha"
                            class="form-control pr-5"
                            placeholder="Confirme a nova senha"
                            pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                            title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                            required>

                        <span class="eye-inside"
                            onclick="toggleSenhaModal('confirma_senha', this)">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>

                    <div id="msgSenha" class="text-danger small"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="atualizarSenha()">Atualizar</button>
                </div>

            </div>
        </div>
    </div>

    <script src="../../assets/js/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
    <script src="../../assets/js/bs-init.js"></script>
    <script src="../../assets/js/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.tablesorter/2.31.2/js/jquery.tablesorter.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.tablesorter/2.31.2/js/widgets/widget-filter.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.tablesorter/2.31.2/js/widgets/widget-storage.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="../../assets/js/Ludens---1-Index-Table-with-Search--Sort-Filters-v20-Ludens---1-Index-Table-with-Search--Sort-Filters.js"></script>
    <script src="../../assets/js/Ludens---1-Index-Table-with-Search--Sort-Filters-v20-Ludens---Material-UI-Actions.js"></script>
    <script src="../../assets/js/theme.js"></script>
    <script type="text/javascript" src="../../assets/js/operacoes.js"></script>
    <!--script src="../../assets/socket.io/client-dist/socket.io.js"></script-->

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <!--script src="http://localhost:3001"></script-->

    <script>

        function hora() {
            var data = new Date();

            var hora = data.getHours(); // 0-23
            var min = data.getMinutes(); // 0-59
            var seg = data.getSeconds(); // 0-59
            if (hora < 10) {
                hora = '0' + hora;
            }
            if (min < 10) {
                min = '0' + min;
            }
            if (seg < 10) {
                seg = '0' + seg;
            }

            var horaatual = hora + ':' + min + ':' + seg;
            $("#horario").text(horaatual);
        }

        function atualizarSenha() {
            const senha = document.getElementById('nova_senha').value;
            const confirma = document.getElementById('confirma_senha').value;
            const msg = document.getElementById('msgSenha');

            msg.innerHTML = '';

            if (senha.length < 8) {
                msg.innerHTML = 'A senha deve ter no mínimo 8 caracteres.';
                return;
            }

            if (senha !== confirma) {
                msg.innerHTML = 'As senhas não conferem.';
                return;
            }

            fetch('../../models/troca_senha_ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ senha })
            })
            .then(r => r.json())
            .then(d => {
                if (d.status === 'ok') {
                    alert('Senha atualizada com sucesso!');
                    location.reload();
                } else {
                    msg.innerHTML = d.msg;
                }
            });
        }

        function toggleSenhaModal(campoId, el) {
            const input = document.getElementById(campoId);
            const icon = el.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        //Função para pesquisar texto na pagina da web (tipo ctrl+c)
        let matchedElements = [];
        let currentElementView = 0;

        const findOnClick = () => {
            const inputText = document.getElementById('userFindInputText').value.toLowerCase(); //Get the text from the search input
            const elements = document.querySelectorAll('p, span, td'); //Select all <p> and <span> elements
            const foundEarly = Array.from(document.getElementsByClassName('found')); // Get all elements previously found
            matchedElements = [];

            if (foundEarly.length > 0){
                foundEarly.forEach((element) => {
                    $(".found").css("background-color", "");
                    element.classList.remove('found');
                }) // Remove the found class from them to execute a new search
            }

            elements.forEach((element) => {
                if (element.textContent.toLowerCase().includes(inputText) && inputText != ''){ // Check if element has the text on the search input and is not a empty string
                    matchedElements.push(element);
                }
            })

            matchedElements.forEach((element) => {
                element.className = 'found'; // Set the class found which has an selector on css to set a yellow color
                $('.found').css('background-color', 'yellow');
            })

            firstElement();
        }

        const firstElement = () => {
            currentElementView = 0;
            matchedElements[0].scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            })
        }

        const nextElement = () => {
            if (currentElementView < matchedElements.length-1){
                currentElementView++
            }
            matchedElements[currentElementView].scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            })
        }

        const prevElement = () => {
            if (currentElementView > 0){
                currentElementView--
            }
            matchedElements[currentElementView].scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            })
        }

    </script>

</body>
</html>