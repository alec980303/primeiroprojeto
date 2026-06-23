<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tela de login treinamento</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif; 
            background-image: linear-gradient(45deg, blue, green);
        }
        div{
           background-color: rgba(0, 0, 0, 0.7);
           position: absolute;
           top: 50%;
           left: 50%;
           transform: translate(-50%,-50%);
           padding: 75px;
           border-radius: 17%;
           color: white;

        }
        input{
           padding: 10%; 
           border: none;
           outline: none;
           font-size: 80%;

        }
        button{
           background-color: darkturquoise ; 
           border: none;

        }
    </style>
                
    
    
</head>
<body>
    <div>
        <form method="post" action="validar.php">
            <h1>LOGIN</h1>
            <input type="text" name="login" value='' placeholder="login"  required>
            <br><br>
            <input type="password" name="senha" value='' placeholder="senha" required>
            <br><br>
            <button type="submit">Enviar</button>
        </form>
    </div>

   
</body>
</html>
