package demo_bd;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.SQLException;
import java.util.ArrayList;
import java.util.List;
import java.sql.ResultSet;

public class AlunoDAO {

    public void insereAluno() {
        String sql = "INSERT INTO aluno (nome, email, idade) VALUES (?, ?, ?)";

        // Uso do Try-With-Ressources
        // Fecha os recursos depois de executado o bloco do try
        try (Connection con = Conector_BD.ligar(); 
             PreparedStatement ps = con.prepareStatement(sql)) 
        {
            ps.setString(1, "Ana Silva");
            ps.setString(2, "ana@exemplo.pt");
            ps.setInt(3, 19);

            int linhas = ps.executeUpdate();
            System.out.println(linhas + " registo inserido.");
        } catch (SQLException e) {
            System.out.println("Erro ao inserir o aluno: " + e.getMessage());
        }
    }
    
    // Listar todos os alunos
    public List<Aluno> listarAlunos() throws SQLException {

        List<Aluno> alunos = new ArrayList<>();

        String sql = "SELECT id, nome, email, idade FROM aluno";

        try (Connection con = Conector_BD.ligar();
            PreparedStatement ps = con.prepareStatement(sql);
            // Um resultset, é uma "tabela" com os resultados do SELECT efetuado
            ResultSet rs = ps.executeQuery()) 
            {
                while (rs.next()) { //rs.next - Move para a próxima linha até NULL (fim)
                    // Trazer os dados da Base de dados
                    // Cada volta no ciclo, traz uma linha completa
                    int id = rs.getInt("id");
                    String nome = rs.getString("nome");
                    String email = rs.getString("email");
                    int idade = rs.getInt("idade");

                Aluno aluno = new Aluno(id, nome, email, idade);
                // Adicionar os alunos ao arraylist
                alunos.add(aluno);
            }
        }

        return alunos;
    }
    
    
}
