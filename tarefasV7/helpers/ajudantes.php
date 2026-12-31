<?php 
    use PHPMailer\PHPMailer\PHPMailer;

    function traduzirPrioridade($codigo){
        $prioridade = '';

        switch($codigo){
            case 1:
                $prioridade = 'Baixa';
                break;
            case 2:
                $prioridade = 'Média';
                break;
            case 3:
                $prioridade = 'Alta';
                break;
        }
        return $prioridade;
    }

    function dataParaExibir($data){
        if($data == "" || $data == "0000-00-00"){
                return "";
        }

        $dados = DateTime::createFromFormat('Y-m-d',$data);

        return $dados -> format('d/m/Y');
    }

    function temPost(){
         return count($_POST) > 0;
     }

    function tratarAnexo($anexo){
        $regex = '/\.(pdf|zip)$/';
        $retorno = preg_match($regex,$anexo['name']);
        if($retorno === 0){
            return false;
        }
        move_uploaded_file(
            $anexo['tmp_name'],
            __DIR__. "/../anexos/{$anexo['name']}"
        );
        return true;
    }

    function gravarLog($mensagem){
        $datahora = date("Y-m-d H:i:s");
        $mensagem = "{$datahora} {$mensagem}\n";
        file_put_contents("mensagens.log",$mensagem,FILE_APPEND);
    }

    function enviarEmail(Tarefa $tarefa){
        require "bibliotecas/PHPMailer/inc.php";
        //Acessar a aplicação de e-mails
        //Fazer Autenticação com usuário e senha
        //Usar a opção para escrever um e-mail
        $email = new PHPMailer();
        //$email->SMTPDebug = 2;
        $email->isSMTP();
        $email->Host = "smtp.gmail.com";
        $email->Port = 587;
        $email->SMTPSecure = 'tls';
        $email->SMTPAuth = true;
        $email->Username = "meuemail@gmail.com";
        $email->Password = "XXXXXXXXXX";
        $email->setFrom("meuemail@gmail.com","Avisador de Tarefas");
        //Digitar o destinatário
        $email->addAddress(EMAIL_NOTIFICACAO);
        //Digitar o assunto
        $email->Subject = "Aviso de Tarefa: {$tarefa->getNome()}";
        //Escrever o corpo
        $corpo = prepararCorpoEmail($tarefa);
        $email->msgHTML($corpo);
        //Adicionar anexos,quando necessário
        foreach($tarefa->getAnexos() as $anexo){
            $email->addAttachment("anexos/{$anexo->getArquivo()}");
        }
        //Usar a opção de enviar e-mail
        if(!$email->send()){
            gravarLog($email->ErrorInfo);
        }
    }
    
    function prepararCorpoEmail(Tarefa $tarefa){
        ob_start();
         include "templateEmail.php";
         $corpo = ob_get_contents();
        ob_end_clean();
        return $corpo;
    }

?>