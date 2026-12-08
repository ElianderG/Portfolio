<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Projetos e capacidades exibidos na landing.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'PetComCarinho',
                'slug' => 'petcomcarinho',
                'category' => 'profissional',
                'summary' => 'Marketplace que conecta ONGs, criadores e lojas do segmento pet, reunindo adoção responsável e comercialização de animais e produtos em uma única plataforma.',
                'description' => "O PetComCarinho é um marketplace que reúne diferentes iniciativas do universo pet. ONGs podem divulgar animais para adoção gratuitamente, enquanto criadores e lojas podem anunciar animais e produtos, pagando um percentual sobre as vendas.\n\nA plataforma foi desenvolvida com Laravel 13 e Vue 3, utilizando Inertia para integrar o frontend ao backend. Conta com autenticação por sessão e banco de dados MySQL.",
                'url' => 'https://petcomcarinho.com.br/',
                'repository_url' => 'https://github.com/ElianderG/CutnessCare',
                'image' => '/projects/petcomcarinhonew.jpg',
                'images' => null,
                'stack' => ['Laravel', 'Vue.js', 'Inertia', 'Tailwind CSS', 'MySQL'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Glowing Star',
                'slug' => 'glowing-star',
                'category' => 'entretenimento',
                'summary' => 'Jogo narrativo de gerenciamento no qual você assume o papel de moderador de uma streamer, tomando decisões que afetam o crescimento e o futuro do canal.',
                'description' => "Em Glowing Star, você assume o papel de moderador de um canal de streaming. Sua missão é manter a comunidade ativa, apoiar a streamer e administrar situações do cotidiano, equilibrando o crescimento do canal com a saúde e a reputação de todos os envolvidos.\n\nO jogo foi desenvolvido em Laravel 13, com interface em Blade, Alpine.js e Tailwind CSS. Sua apresentação simula um ambiente desktop, com janelas interativas e barra de tarefas.",
                'url' => null,
                'repository_url' => null,
                'image' => '/projects/glowing-star-inicial.jpg',
                'images' => [
                    ['src' => '/projects/glowing-star-inicial.jpg', 'alt' => 'Tela inicial do Glowing Star'],
                    ['src' => '/projects/glowing-star-jogo.jpg', 'alt' => 'Tela de jogo do Glowing Star'],
                ],
                'stack' => ['Laravel', 'Blade', 'Alpine.js', 'Tailwind CSS', 'MySQL'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Artopulis',
                'slug' => 'artopulis',
                'category' => 'profissional',
                'summary' => 'Rede social voltada à comunidade artística, onde criadores compartilham suas obras em diferentes linguagens e controlam como seus portfólios são acessados.',
                'description' => "Artopulis é uma rede social que organiza a produção artística em uma cidade dividida por distritos, cada um dedicado a uma linguagem artística. Atualmente, permite publicar obras visuais, textuais e sonoras, com outras categorias planejadas para o futuro.\n\nOs usuários podem criar seus perfis, compartilhar trabalhos e definir a visibilidade de cada publicação, mantendo seus portfólios públicos, privados ou acessíveis por link.\n\nDesenvolvida com Laravel 13, Vue 3, TypeScript e Inertia, a plataforma utiliza autenticação por sessão e integração com o Google, além de banco de dados MySQL.",                
                'url' => 'https://artopulis.elianderg.tech/',
                'repository_url' => null,
                'image' => '/projects/artopulis.jpg',
                'images' => null,
                'stack' => ['Laravel', 'Vue.js', 'Inertia', 'TypeScript', 'Tailwind CSS', 'MySQL'],
                'sort_order' => 3,
            ],
            [
                'title' => 'Rescue Group Beyond',
                'slug' => 'rescue-group-beyond',
                'category' => 'entretenimento',
                'summary' => 'Shoot ’em up vertical com temática de ficção científica, combate sincronizado com a música e multiplayer cooperativo local para até três jogadores.',
                'description' => "Rescue Group Beyond é um shoot 'em up vertical ambientado em um cenário de ficção científica. O protótipo apresenta a primeira fase de uma campanha, com aproximadamente cinco minutos de duração, incluindo ondas de inimigos, um miniboss e um confronto final contra um chefe.\n\nO jogo conta com modo de prática, permitindo repetir trechos específicos da fase, e multiplayer cooperativo local para até três jogadores, cada um com seu próprio campo de jogo. Entre suas mecânicas estão o foco de movimentação, o graze e os ataques especiais dos chefes, chamados Spellcards.\n\nDesenvolvido em Unity 6 com C#, utiliza object pooling para o gerenciamento de projéteis, permitindo lidar com centenas de elementos simultâneos na tela com maior eficiência.",
                'url' => null,
                'repository_url' => 'https://github.com/ElianderG/Rescue-Group-Beyond',
                'image' => '/projects/rescue-group-beyond.jpg',
                'images' => [
                    ['src' => '/projects/rescue-group-beyond.jpg', 'alt' => 'Naves do Rescue Group Beyond sobre o mar'],
                    ['src' => '/projects/rescue-group-beyond-pilotos.jpg', 'alt' => 'As três pilotos e as naves do Rescue Group Beyond'],
                ],
                'stack' => ['Unity', 'C#'],
                'sort_order' => 4,
            ],
        ];

        Project::query()
            ->whereNotIn('slug', array_column($projects, 'slug'))
            ->delete();

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['slug' => $project['slug']],
                $project,
            );
        }

        $skills = [
            'Backend' => ['PHP', 'Laravel', 'REST API', 'Node.js', 'JavaScript', 'Python', 'Filas e workers', 'WebSockets'],
            'Frontend' => ['Vue.js', 'Inertia', 'React', 'Next.js', 'React Native', 'Flutter', 'TypeScript', 'Alpine.js', 'Livewire', 'Tailwind CSS', 'WordPress', 'WooCommerce', 'Elementor'],
            'Dados' => ['MySQL', 'PostgreSQL', 'Redis', 'Prisma', 'Meilisearch'],
            'Infra e deploy' => ['Git', 'GitHub', 'GitHub Actions', 'Docker', 'Linux', 'Nginx', 'PM2', 'Supervisor', "Let's Encrypt", 'phpMyAdmin', 'Hostinger', 'KingHost', 'CloudPanel', 'Vercel', 'Cloudflare', 'Registro.br'],
            'Pagamentos' => ['Asaas', 'Pix', 'Mercado Pago', 'Pagar.me', 'Stripe', 'PayPal', 'Cielo'],
            'Integrações' => ['API do WhatsApp', 'API da Meta', 'Google Analytics', 'Google Auth', 'OpenAI', 'Gemini', 'Ollama', 'Conta Azul', 'NF-e', 'Resend', 'E-mail SMTP', 'OneSignal', 'Playwright', 'Google Play e App Store'],
        ];

        $featured = [
            'PHP', 'Laravel', 'Vue.js', 'Inertia', 'Tailwind CSS', 'MySQL', 'Docker',
            'REST API', 'GitHub', 'Nginx', 'PM2', 'Hostinger', 'Cloudflare',
            'Asaas', 'PayPal', 'Pagar.me',
            'API do WhatsApp', 'API da Meta', 'Google Auth', 'NF-e', 'OneSignal', 'Google Play e App Store',
        ];

        $names = array_merge(...array_values($skills));

        Skill::query()
            ->whereNotIn('name', $names)
            ->delete();

        $order = 0;

        foreach ($skills as $category => $items) {
            foreach ($items as $name) {
                Skill::query()->updateOrCreate(
                    ['name' => $name],
                    ['category' => $category, 'featured' => in_array($name, $featured, true), 'sort_order' => ++$order],
                );
            }
        }
    }
}
