<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Acesso Negado</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding: 1rem;
            background-color: #0F1626; /* Fundo escuro */
            overflow: hidden; /* Evita barras de scroll causadas pelas manchas */
            position: relative;
        }

        /* ----- FUNDO ANIMADO (LIQUID BLOBS) ----- */
        .liquid-bg {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -1; overflow: hidden; filter: blur(80px);
        }
        .blob {
            position: absolute; border-radius: 50%; opacity: 0.4;
            animation: float 12s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }
        .blob-1 { width: 400px; height: 400px; background: #2F5BD8; top: -10%; left: -10%; }
        .blob-2 { width: 300px; height: 300px; background: #FF3B30; bottom: -10%; right: -10%; animation-delay: -4s; }
        .blob-3 { width: 250px; height: 250px; background: #8E44AD; top: 40%; left: 40%; animation-delay: -8s; opacity: 0.2; }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(80px, 50px) scale(1.1); }
        }

        /* ----- CARTÃO DE VIDRO ----- */
        .glass-card {
            position: relative;
            z-index: 10;
            background: rgba(26, 35, 54, 0.7); /* Fundo escuro semi-transparente */
            backdrop-filter: blur(24px); 
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 28px;
            text-align: center;
            color: white;
            max-width: 600px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #FF3B30; /* Vermelho Apple */
            text-shadow: 0 2px 10px rgba(255, 59, 48, 0.4);
            font-weight: 800;
            letter-spacing: -1px;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            color: #E8ECF5;
            font-weight: 500;
        }

        .btn-voltar {
            display: inline-block;
            padding: 0.8rem 2rem;
            background-color: #2F5BD8;
            color: white;
            text-decoration: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 14px rgba(47, 91, 216, 0.3);
        }

        .btn-voltar:hover {
            background-color: #2447AE;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(47, 91, 216, 0.4);
        }
    </style>
</head>
<body>

    <!-- Fundo Animado -->
    <div class="liquid-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- Cartão de Erro -->
    <div class="glass-card">
        <h1>403 - Acesso Negado</h1>
        
        @php
            $mensagem = isset($exception) ? $exception->getMessage() : '';
            if ($mensagem === 'This action is unauthorized.') { $mensagem = ''; }
        @endphp

        @if($mensagem)
            <p>{{ $mensagem }}</p>
        @else
            <p>Parece que tentaste fazer algo para além das tuas permissões de aluno! O teu IP foi registado e enviado para o Diretor da escola. 📸</p>

            <p style="font-size: 0.85rem; color: #A3AEC4; margin-bottom: 2rem;">
                (Estamos a brincar, mas os botões de admin são só para professores!)
            </p>
        @endif

        <a href="{{ url('/') }}" class="btn-voltar">← Voltar ao Painel</a>
    </div>

</body>
</html>