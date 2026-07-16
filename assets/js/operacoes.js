//Mostra Alerta para exclusão de qq registro das tabelas  
function valida(){

    if(!confirm("Deseja realmente excluir esse Registro?")){

        return false;

    }
}

// Converter Segundos para hh:mm:ss
function convertSecondstoTime(given_seconds) {
    dateObj = new Date(given_seconds * 1000);
    hours = dateObj.getUTCHours();
    minutes = dateObj.getUTCMinutes();
    seconds = dateObj.getSeconds();

    // timeString = hours.toString().padStart(2, '0')
    //         + ':' + minutes.toString().padStart(2, '0')
    //         + ':' + seconds.toString().padStart(2, '0');

    timeString = minutes.toString().padStart(2, '0')
            + ':' + seconds.toString().padStart(2, '0');
    return timeString;        
};

// Converter Segundos para hh:mm:ss
function convertSecondstoTimeEsp(given_seconds) {
    dateObj = new Date(given_seconds * 1000);
    hours = dateObj.getUTCHours();
    minutes = dateObj.getUTCMinutes();
    seconds = dateObj.getSeconds();

    timeString = 'Sem Informação';
    if ( minutes.toString().padStart(2, '0') > 0){
        timeString = minutes.toString().padStart(2, '0')
                + ' min. atras';
    };     

    return timeString;        
};

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});
        
