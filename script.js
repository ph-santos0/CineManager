function confirmarExclusao(event) {
    if (!confirm("Tem certeza que deseja excluir este item?")) {
        event.preventDefault();
    }
}

document.addEventListener("DOMContentLoaded", function() {
    let deleteLinks = document.querySelectorAll(".btn-del");
    deleteLinks.forEach(function(link) {
        link.addEventListener("click", confirmarExclusao);
    });
});