<?php

mb_internal_encoding('UTF-8');

session_start();

require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['aluno_id'])) {
    header('Location: loginALUNO.html'); 
    exit;
}
$aluno_id = $_SESSION['aluno_id'];

$id_turma_do_aluno = 0; 

try {
    $stmt_matricula = $conn->prepare("SELECT id_turma FROM matricula WHERE id_aluno = ? LIMIT 1");
    $stmt_matricula->bind_param("i", $aluno_id);
    $stmt_matricula->execute();
    $result_matricula = $stmt_matricula->get_result();
    
    if ($result_matricula->num_rows > 0) {
        $id_turma_do_aluno = $result_matricula->fetch_assoc()['id_turma'];
    }
    $stmt_matricula->close();

} catch (Exception $e) {
    die("Erro ao buscar turma: " . $e->getMessage());
}

$nome_professor = "Professor(a)"; 

if ($id_turma_do_aluno > 0) {
    $stmt_prof = $conn->prepare("
        SELECT P.nome 
        FROM turma T 
        JOIN professor P ON T.id_professor = P.id 
        WHERE T.id = ? LIMIT 1
    ");
    $stmt_prof->bind_param("i", $id_turma_do_aluno);
    $stmt_prof->execute();
    $res_prof = $stmt_prof->get_result();
    
    if ($res_prof->num_rows > 0) {
        $nome_professor = $res_prof->fetch_assoc()['nome'];
    }
    $stmt_prof->close();
}

$jogo_data = [
    'titulo' => 'Nenhum Jogo Ativo',
    'missao' => '',
    'poema' => '',
    'tipo'  => '', 
    'quiz_perguntas' => [],
    'cp_matriz' => [],     
    'cp_palavras' => []   
];
$jogo_ativo = false;

try {
    $stmt = $conn->prepare("SELECT id_jogo FROM jogo_envio WHERE id_turma = ? ORDER BY data_envio DESC LIMIT 1");
    $stmt->bind_param("i", $id_turma_do_aluno);
    $stmt->execute();
    $res = $stmt->get_result();
    $id_jogo = ($res->num_rows > 0) ? $res->fetch_assoc()['id_jogo'] : 0;
    $stmt->close();

    if ($id_jogo > 0) {
        $stmt = $conn->prepare("
            SELECT J.id, J.titulo, J.missao, J.tipo, J.tamanho_grade, J.pontos, P.texto 
            FROM jogo J
            LEFT JOIN poema P ON J.id_poema = P.id
            WHERE J.id = ?
        ");
        $stmt->bind_param("i", $id_jogo);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $info = $res->fetch_assoc();
            $jogo_ativo = true;

            $jogo_data['id'] = $info['id'];
            $jogo_data['titulo'] = $info['titulo'];
            $jogo_data['missao'] = $info['missao'];
            $jogo_data['poema']  = $info['texto'];
            $jogo_data['tipo']   = $info['tipo'];
            $jogo_data['pontos'] = $info['pontos']; 

            // --- VERIFICAÇÃO DE CONCLUSÃO ---
            $jogo_concluido = false;
            $stmt_check = $conn->prepare("SELECT id FROM aluno_frequencia WHERE id_aluno = ? AND id_jogo = ? LIMIT 1");
            $stmt_check->bind_param("ii", $aluno_id, $id_jogo);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                $jogo_concluido = true;
            }
            $stmt_check->close();

            // --- LÓGICA DO QUIZ ---
            if ($info['tipo'] === 'Quiz') {
                $stmt_p = $conn->prepare("
                    SELECT p.id as pid, p.texto_pergunta, p.pontos, r.id as rid, r.texto_resposta, r.is_correta
                    FROM jogo_quiz_pergunta p
                    JOIN jogo_quiz_resposta r ON p.id = r.id_pergunta
                    WHERE p.id_jogo = ?
                    ORDER BY p.ordem, p.id
                ");
                $stmt_p->bind_param("i", $id_jogo);
                $stmt_p->execute();
                $res_p = $stmt_p->get_result();
                
                $temp = [];
                while ($row = $res_p->fetch_assoc()) {
                    $pid = $row['pid'];
                    if (!isset($temp[$pid])) {
                        $temp[$pid] = [
                            'texto' => $row['texto_pergunta'], 
                            'pontos' => $row['pontos'], 
                            'respostas' => []
                        ];
                    }
                    $temp[$pid]['respostas'][] = [
                        'id' => $row['rid'],
                        'texto' => $row['texto_resposta'],
                        'correta' => $row['is_correta']
                    ];
                }
                foreach ($temp as &$t) { shuffle($t['respostas']); }
                $jogo_data['quiz_perguntas'] = $temp;
                $stmt_p->close();

            // --- LÓGICA DO CAÇA-PALAVRAS ---
            } elseif ($info['tipo'] === 'Cacapalavra') {

                $stmt_cp = $conn->prepare("SELECT palavra FROM jogo_cacapalavra WHERE id_jogo = ?");
                $stmt_cp->bind_param("i", $id_jogo);
                $stmt_cp->execute();
                $res_cp = $stmt_cp->get_result();
                
                $palavras = [];
                while ($r = $res_cp->fetch_assoc()) {
                    $palavras[] = mb_strtoupper($r['palavra'], 'UTF-8');
                }
                $jogo_data['cp_palavras'] = $palavras;
                $stmt_cp->close();

                $tam = 15;
                if (!empty($info['tamanho_grade'])) {
                    $parts = explode('x', $info['tamanho_grade']);
                    $tam = (int)$parts[0];
                }

                $mat = array_fill(0, $tam, array_fill(0, $tam, '.'));
                $alf = range('A','Z');
                $direcoes = [[1,0],[0,1],[1,1]]; 

                $colocar = function(array &$M, string $PAL, array $DIRS) {
                    $n = count($M);
                    $clean = preg_replace('/[^A-Z]/', '', iconv('UTF-8','ASCII//TRANSLIT',$PAL));
                    if(!$clean) return false;
                    $len = strlen($clean);
                    
                    for($t=0; $t<100; $t++){
                        [$dx,$dy] = $DIRS[array_rand($DIRS)];
                        $x = rand(0, $n-1); $y = rand(0, $n-1);
                        if ($x + $dx*($len-1) >= $n || $y + $dy*($len-1) >= $n) continue;

                        $ok = true;
                        for($i=0;$i<$len;$i++) {
                            $c = $M[$y+$dy*$i][$x+$dx*$i];
                            if ($c !== '.' && $c !== $clean[$i]) { $ok=false; break; }
                        }
                        if(!$ok) continue;

                        for($i=0;$i<$len;$i++) {
                            $M[$y+$dy*$i][$x+$dx*$i] = $clean[$i];
                        }
                        return true;
                    }
                    return false;
                };

                foreach ($palavras as $p) { $colocar($mat, $p, $direcoes); }

                for($i=0;$i<$tam;$i++){
                    for($j=0;$j<$tam;$j++){
                        if($mat[$i][$j]==='.') $mat[$i][$j] = $alf[array_rand($alf)];
                    }
                }
                $jogo_data['cp_matriz'] = $mat;
            }
        }
        $stmt->close();
    }
} catch (Exception $e) {   
}
$conn->close();
?>