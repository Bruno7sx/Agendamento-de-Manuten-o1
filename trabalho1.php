<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGENDAMENTO DE MANUTENÇÃO</title>
    <link rel="stylesheet" href="trabalho.css">
    </head>
<body>
    <form action="pagina2.php" method="post" class="form-container">
        
        <div class="form-group">
            <label>Insira seu nome completo:</label>
            <input type="text" name="nome" required>
        </div>

        <div class="form-group">
            <label>Insira seu numero de contato:</label>
            <input type="text" name="telefone" placeholder="DDD-XXXX-XXXX" required>
        </div>

        <div class="form-group">
            <label>Selecione o aparelho:</label>
            <div class="radio-options">
                <label><input type="radio" name="aparelho_radio" value="Micro Ondas" required>Micro Ondas</label>
                <label><input type="radio" name="aparelho_radio" value="Maquina de Lavar">Maquina de Lavar</label>
                <label><input type="radio" name="aparelho_radio" value="Fogao">Fogão</label>
                <label><input type="radio" name="aparelho_radio" value="Geladeira">Geladeira</label>
                <label><input type="radio" name="aparelho_radio" value="Outros">Outros:</label>
                <input type="text" name="aparelho_texto" placeholder="Especifique o aparelho">
            </div>
        </div>

        <div class="form-group">
            <label>Data para o atendimento:</label>
            <input type="date" name="data" required>
        </div>
        
        <div class="form-group">
            <label>Descrição do problema:</label>
            <input type="text" name="descricao" required>
        </div>

        <input type="submit" value="Enviar" class="primary-btn"> 
    </form>
</body>
</html>