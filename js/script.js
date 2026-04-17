function abrirModal(titulo, descricao, preco, imagem){

const modal = document.getElementById("modalLivro")

document.getElementById("modalImg").src = imagem
document.getElementById("modalTitulo").innerText = titulo
document.getElementById("modalDescricao").innerText = descricao
document.getElementById("modalPreco").innerText = "R$ " + preco

modal.style.display = "flex"

}

function fecharModal(){
document.getElementById("modalLivro").style.display = "none"
}