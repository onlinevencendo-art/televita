<?php
$service = isset($_GET['service']) ? strtolower($_GET['service']) : '';

switch ($service) {
    case 'upa':
        $logoUrl = 'https://www.pmvc.ba.gov.br/wp-content/uploads/upa-1024.jpg';
        break;
    case 'unimed':
        $logoUrl = 'https://aracruz.es.gov.br/storage/portal-antigo/Banner_Noticias_UPA-msf1s4237slk3liblg35194btzg8pynt2vw9gn9goc.jpg';
        break;
    case 'sus':
        $logoUrl = 'https://aracruz.es.gov.br/storage/portal-antigo/Banner_Noticias_UPA-msf1s4237slk3liblg35194btzg8pynt2vw9gn9goc.jpg';
        break;
    default:
        $logoUrl = 'https://via.placeholder.com/200x60?text=Logo+Padr%C3%A3o';
        break;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validação de Documento</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animação do Loading */
        .loader {
            border-top-color: #16a34a;
            animation: spinner 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
        }
        @keyframes spinner {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* 1. Animação de entrada do círculo (Efeito Mola/Bounce) */
        .animate-bounce-in {
            animation: bounceIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            transform: scale(0);
            opacity: 0;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* 2. Animação desenhando o check no SVG */
        .animate-draw-check {
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: drawCheck 0.5s ease-out forwards;
            animation-delay: 0.3s; /* Aguarda o círculo aparecer */
        }
        @keyframes drawCheck {
            to { stroke-dashoffset: 0; }
        }

        /* 3. Animação do texto subindo suavemente (Fade Up) */
        .animate-fade-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.5s ease-out forwards;
        }
        .delay-1 { animation-delay: 0.5s; }
        .delay-2 { animation-delay: 0.65s; }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50 h-screen flex flex-col font-sans text-gray-800 overflow-hidden">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-100 py-4 flex justify-center items-center w-full relative z-10">
        <img src="<?php echo htmlspecialchars($logoUrl); ?>" alt="Logo do Serviço" class="h-12 object-contain">
    </nav>

    <!-- Área de Conteúdo Central -->
    <main class="flex-grow flex flex-col justify-center items-center px-4 relative">

        <!-- Seção de Loading -->
        <div id="loading-section" class="flex flex-col items-center transition-all duration-500 ease-in-out transform">
            <div class="loader rounded-full border-4 border-t-4 border-gray-200 h-16 w-16 mb-5 shadow-sm"></div>
            <p class="text-gray-600 font-medium text-lg animate-pulse">Verificando autenticidade...</p>
        </div>

        <!-- Seção de Sucesso (Oculta por padrão) -->
        <div id="success-section" class="hidden absolute flex flex-col items-center w-full">
            
            <!-- Círculo e Ícone -->
            <div class="animate-bounce-in bg-green-100 rounded-full p-5 mb-5 shadow-md border border-green-200">
                <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <!-- Classe adicionada para desenhar a linha -->
                    <path class="animate-draw-check" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <!-- Textos com entrada escalonada -->
            <h2 class="animate-fade-up delay-1 text-2xl md:text-3xl font-bold text-gray-800">Documento Válido</h2>
            <p class="animate-fade-up delay-2 text-gray-500 mt-2 text-center max-w-sm leading-relaxed">
                Este documento foi consultado na base de dados e sua autenticidade foi confirmada com sucesso.
            </p>
        </div>

    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const loadingSection = document.getElementById('loading-section');
            const successSection = document.getElementById('success-section');

            setTimeout(() => {
                // 1. Encolhe e apaga o loading suavemente
                loadingSection.style.opacity = '0';
                loadingSection.style.transform = 'scale(0.8)';

                // 2. Aguarda a transição de saída para trocar os elementos
                setTimeout(() => {
                    loadingSection.classList.add('hidden');
                    
                    // Exibe a seção de sucesso
                    // As animações CSS (-bounce-in, -draw-check, -fade-up) 
                    // começarão a rodar automaticamente assim que o 'hidden' for removido
                    successSection.classList.remove('hidden');
                    
                }, 400); // 400ms para dar tempo do loading sumir bonito

            }, 4000); // 4 segundos de simulação
        });
    </script>
</body>
</html>