const form = document.getElementById('formUnicornio');
const statusMsg = document.getElementById('mensagem');

form.addEventListener('submit', async (event) => {
    event.preventDefault(); 
    
    const dados = {
        name: document.getElementById('nome').value,
        age: parseInt(document.getElementById('idade').value),
        colour: document.getElementById('cor').value
    };

    statusMsg.innerText = "Enviando dados para o Back-End...";

    try {
        const resposta = await fetch('API-create.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dados) 
        });

        const resultado = await resposta.json();

        if (resposta.ok) {
            statusMsg.innerText = "✅ Unicórnio salvo com sucesso! ID: " + resultado._id;
            form.reset(); 
        } else {
            statusMsg.innerText = "Erro: " + (resultado.mensagem || "Erro desconhecido");
        }
    } catch (erro) {
        statusMsg.innerText = "Erro de conexão com o servidor.";
        console.error(erro);
    }
});