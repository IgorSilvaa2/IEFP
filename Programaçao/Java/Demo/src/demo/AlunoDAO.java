package demo;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.SQLException;

public class AlunoDAO {

    public void InserirAluno(Aluno a) {
        String sql = """
    INSERT INTO aluno (nome, email, idade)
    VALUES (?, ?, ?)
    """;

        try (Connection con = Conector_BD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            ps.setString(1, a.getNome());
            ps.setString(2, a.getEmail());
            ps.setInt(3, a.getIdade());

            int linhas = ps.executeUpdate();
            System.out.println(linhas + " registo inserido.");
        } catch (SQLException e) {
            System.out.println("Erro ao inserir na base de dados: " + e.getMessage());
        }

    }
}
