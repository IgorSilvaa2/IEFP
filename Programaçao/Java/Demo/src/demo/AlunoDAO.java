// Define o pacote ao qual esta classe pertence.
package demo;

// Representa uma ligação à base de dados.
import java.sql.Connection;

// Permite preparar e executar instruções SQL com parâmetros.
import java.sql.PreparedStatement;

// Permite tratar exceções relacionadas com operações SQL.
import java.sql.SQLException;

// Classe DAO (Data Access Object).
// Responsável pelas operações dos alunos na base de dados.
public class AlunoDAO {

    // Método responsável por inserir um aluno na base de dados.
    // Recebe como parâmetro um objeto da classe Aluno.
    // void indica que o método não retorna nenhum valor.
    public void inserirAluno(Aluno a) {

        // Guarda a instrução SQL numa variável do tipo String.
        // INSERT INTO indica a tabela e as colunas onde serão inseridos os dados.
        // Os pontos de interrogação (?) representam parâmetros
        // que serão preenchidos posteriormente.
        String sql = """
    INSERT INTO aluno (nome, email, idade)
    VALUES (?, ?, ?)
    """;

        // Estabelece uma ligação à base de dados através do método ligar().
        // Prepara a instrução SQL através do método prepareStatement().
        // A ligação (con) e o PreparedStatement (ps) são fechados
        // automaticamente no final do try.
        try (Connection con = Conector_BD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            // Substitui o primeiro parâmetro (?) pelo nome do aluno.
            // getNome() obtém o nome guardado no objeto a.
            ps.setString(1, a.getNome());

            // Substitui o segundo parâmetro (?) pelo email do aluno.
            // getEmail() obtém o email guardado no objeto a.
            ps.setString(2, a.getEmail());

            // Substitui o terceiro parâmetro (?) pela idade do aluno.
            // setInt() é utilizado porque a idade é um número inteiro.
            ps.setInt(3, a.getIdade());

            // Executa a instrução SQL na base de dados.
            // executeUpdate() retorna a quantidade de registos afetados.
            // Esse valor é guardado na variável linhas.
            int linhas = ps.executeUpdate();

            // Apresenta a quantidade de registos inseridos.
            System.out.println(linhas + " registo inserido.");

        } catch (SQLException e) {

            // Caso ocorra um erro durante a operação na base de dados,
            // apresenta a mensagem correspondente à exceção.
            System.out.println("Erro ao inserir na base de dados: " + e.getMessage());
        }

    }
}