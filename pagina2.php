<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento Confirmado</title>
    </head>
<body>
    <div class="confirmation-card">
        <?php
        $nome = "Cliente";
        $data_agendamento = "a ser confirmada";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST['nome'] ?? $nome;
            $data_agendamento_raw = $_POST['data'] ?? null;
            
            
            if ($data_agendamento_raw) {
                $data_agendamento = date('d/m/Y', strtotime($data_agendamento_raw));
            }
        }

       
        $data_exibicao = $data_agendamento === "a ser confirmada" ? date('d/m/Y') : $data_agendamento;
        ?>

        <h2>Agendamento Confirmado!</h2>
        <p>Obrigado(a) **<?php echo htmlspecialchars($nome); ?>** pela preferência!</p>
        <p>Seu Agendamento está marcado para a data: **<?php echo $data_exibicao; ?>**</p>
        <p class="whatsapp-info">
            Qualquer Dúvida ou Problema pode nos contatar pelo nosso WhatsApp: 📞 **(31) 9 4002-8422**
        </p>
    </div>
    
    <a href="trabalho1.php" class="voltar-btn primary-btn">↩️ Realizar Novo Agendamento</a> 

</body>
</html>