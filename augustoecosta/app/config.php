<?php
declare(strict_types=1);

/**
 * Configuração central. Valores sensíveis vêm do .env (fora do versionamento).
 * Conteúdo institucional (fatos) vem do Dossiê informativo A&C.
 */

namespace AEC;

final class Env
{
    private static array $data = [];

    public static function load(string $file): void
    {
        if (!is_file($file)) return;
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
            [$k, $v] = explode('=', $line, 2);
            $v = trim($v);
            // remove comentário inline (" # ...") quando o valor não está entre aspas
            if ($v !== '' && $v[0] !== '"' && $v[0] !== "'") {
                $v = trim(preg_replace('/\s+#.*$/', '', $v));
            }
            $v = trim($v, "\"'");
            self::$data[trim($k)] = $v;
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        $v = self::$data[$key] ?? getenv($key);
        return ($v === false || $v === null || $v === '') ? $default : (string)$v;
    }
}

Env::load(dirname(__DIR__) . '/.env');

const ROOT = __DIR__ . '/..';

function site(): array
{
    static $site = null;
    if ($site) return $site;

    $url = rtrim(Env::get('APP_URL', 'https://augustoecosta.com.br'), '/');

    return $site = [
        'env'        => Env::get('APP_ENV', 'production'),
        'url'        => $url,
        'name'       => 'Augusto & Costa',
        'legal_name' => 'Augusto & Costa – Advogados',
        'tagline'    => 'O exercício da lei em favor dos seus direitos',
        'locale'     => 'pt_BR',
        'version'    => '2.0.0',
        'updated'    => '2026-12-05',

        // Contato (fonte: Dossiê A&C)
        'phones' => [
            ['label' => 'Atendimento 1', 'display' => '(27) 99702-5053', 'tel' => '+5527997025053', 'wa' => '5527997025053'],
            ['label' => 'Atendimento 2', 'display' => '(27) 99747-3208', 'tel' => '+5527997473208', 'wa' => '5527997473208'],
        ],
        'email'   => Env::get('MAIL_TO', 'augustoecosta.advs@gmail.com'),
        'address' => [
            'street'   => 'Avenida Brasil, 725, Sala 110',
            'district' => 'Novo Horizonte',
            'city'     => 'Serra',
            'state'    => 'ES',
            'zip'      => '29163-331',
            'country'  => 'BR',
        ],
        'instagram' => 'https://www.instagram.com/augusto.costa.advogados/',
        'maps_url'  => Env::get('GOOGLE_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=Augusto+%26+Costa+Advogados+Serra+ES'),

        'rating' => [
            'value'   => Env::get('GOOGLE_RATING', '5.0'),
            'count'   => (int)Env::get('GOOGLE_REVIEWS', '78'),
        ],

        // Regulatório (exibido somente se preenchido)
        'oab_sociedade' => Env::get('OAB_SOCIEDADE'),

        // Medição
        'ga4'        => Env::get('GA4_ID'),
        'meta_pixel' => Env::get('META_PIXEL_ID'),
        'gsc_token'  => Env::get('GOOGLE_SITE_VERIFICATION'),

        // Mail
        'mail' => [
            'to'     => Env::get('MAIL_TO', 'augustoecosta.advs@gmail.com'),
            'from'   => Env::get('MAIL_FROM', 'no-reply@augustoecosta.com.br'),
            'host'   => Env::get('SMTP_HOST'),
            'port'   => (int)Env::get('SMTP_PORT', '587'),
            'user'   => Env::get('SMTP_USER'),
            'pass'   => Env::get('SMTP_PASS'),
            'secure' => Env::get('SMTP_SECURE', 'tls'),
        ],
        'rate_limit' => (int)Env::get('LEAD_RATE_LIMIT', '5'),
    ];
}

/**
 * Áreas de atuação — escopo conforme Dossiê (seção 4).
 * "situacoes": exemplos de momentos em que a pessoa nos procura (linguagem do cliente, sem jargão).
 */
function areas(): array
{
    return [
        [
            'slug' => 'civil', 'num' => '01', 'nome' => 'Direito Civil',
            'resumo' => 'Contratos, indenizações e patrimônio: as questões que atravessam o dia a dia, resolvidas dentro e fora do tribunal.',
            'escopo' => ['Contratos e obrigações', 'Responsabilidade civil e indenizações', 'Questões patrimoniais', 'Posse e propriedade'],
            'situacoes' => 'Um contrato foi descumprido, houve um dano ou existe uma disputa por bens.',
        ],
        [
            'slug' => 'previdenciario', 'num' => '02', 'nome' => 'Direito Previdenciário',
            'resumo' => 'Concessão, revisão e manutenção de benefícios junto ao INSS, com atenção a cada requisito e a cada prazo.',
            'escopo' => ['Aposentadorias', 'Auxílios e pensões', 'Benefício assistencial (BPC/LOAS)', 'Revisão e manutenção de benefícios'],
            'situacoes' => 'Um benefício foi negado, cortado ou concedido em valor que não parece correto.',
        ],
        [
            'slug' => 'penal', 'num' => '03', 'nome' => 'Direito Penal',
            'resumo' => 'Defesa técnica integral em inquéritos policiais e processos criminais, com assistência desde o primeiro momento.',
            'escopo' => ['Inquéritos policiais', 'Processos criminais', 'Acompanhamento e defesa técnica', 'Demais questões na esfera penal'],
            'situacoes' => 'Você ou alguém da família está sendo investigado, intimado ou respondendo a um processo.',
        ],
        [
            'slug' => 'trabalho', 'num' => '04', 'nome' => 'Direito do Trabalho',
            'resumo' => 'Solução de conflitos nas relações de trabalho, em todas as esferas e instâncias, e consultoria preventiva.',
            'escopo' => ['Defesa de direitos trabalhistas', 'Atuação judicial e administrativa', 'Consultoria preventiva para empresas', 'Todas as instâncias'],
            'situacoes' => 'Houve uma demissão, uma verba não paga ou um conflito com o empregador ou com o colaborador.',
        ],
        [
            'slug' => 'familia', 'num' => '05', 'nome' => 'Direito da Família',
            'resumo' => 'Decisões que mexem com a vida pessoal, conduzidas com zelo, discrição e comprometimento.',
            'escopo' => ['Divórcio e separação', 'Guarda e pensão alimentícia', 'Inventário e partilha de bens', 'Regularização de união estável'],
            'situacoes' => 'Uma separação, a guarda dos filhos, uma pensão ou a partilha de uma herança estão em jogo.',
        ],
        [
            'slug' => 'consumidor', 'num' => '06', 'nome' => 'Direito do Consumidor',
            'resumo' => 'Assessoria nos dois lados da relação de consumo: consumidores contra práticas abusivas e empresas em adequação e defesa.',
            'escopo' => ['Práticas abusivas e falhas na prestação de serviço', 'Defesa do consumidor', 'Adequação e defesa de empresas', 'Litígios de consumo'],
            'situacoes' => 'Um serviço falhou, uma cobrança é indevida ou a sua empresa precisa se adequar ou se defender.',
        ],
    ];
}

function faq(): array
{
    $s = site();
    $addr = $s['address'];
    return [
        [
            'q' => 'Por onde eu começo se nunca precisei de um advogado?',
            'a' => 'Pelo WhatsApp ou por telefone: você conta o que aconteceu, com as suas palavras, sem precisar de termos jurídicos. A equipe indica qual área cuida do seu caso e combina o próximo passo. Se houver intimação, notificação ou prazo, informe logo no início.',
        ],
        [
            'q' => 'Quanto custa contratar o escritório?',
            'a' => 'Os honorários dependem da área, da complexidade e da duração do caso, e são combinados por escrito antes do início do trabalho, conforme o Código de Ética e Disciplina da OAB. Por isso não existe um valor único: ele é definido depois de entender a sua situação.',
        ],
        [
            'q' => 'Eu tenho chance de ganhar o meu caso?',
            'a' => 'Nenhum advogado pode garantir resultado, e a OAB proíbe essa promessa. O que fazemos é analisar os fatos e os documentos e apresentar com clareza as possibilidades, os riscos e os caminhos disponíveis, para que a decisão seja sua e informada.',
        ],
        [
            'q' => 'Quais documentos devo reunir antes de falar com vocês?',
            'a' => 'Um documento de identificação e tudo o que tiver relação com o caso: contratos, mensagens, notificações, intimações, decisões, carta de concessão ou negativa de benefício, extratos e comprovantes. Se faltar algo, não deixe de entrar em contato: a equipe orienta o que reunir.',
        ],
        [
            'q' => 'O escritório atende pessoas físicas e empresas?',
            'a' => 'Sim. A atuação cobre a defesa de interesses de pessoas físicas e jurídicas, tanto na esfera extrajudicial e administrativa quanto no contencioso judicial, em diversas instâncias.',
        ],
        [
            'q' => 'O que torna a equipe "multidisciplinar" na prática?',
            'a' => 'Profissionais de diferentes ramos do Direito analisam o caso em conjunto. Um problema trabalhista pode ter reflexo previdenciário, e um conflito familiar pode envolver questões patrimoniais. A visão integrada permite considerar todas essas nuances antes de qualquer decisão.',
        ],
        [
            'q' => 'Onde fica o escritório?',
            'a' => "Na {$addr['street']}, bairro {$addr['district']}, {$addr['city']}/{$addr['state']}, CEP {$addr['zip']}. O contato pode começar pelo WhatsApp, nos números {$s['phones'][0]['display']} e {$s['phones'][1]['display']}.",
        ],
    ];
}
