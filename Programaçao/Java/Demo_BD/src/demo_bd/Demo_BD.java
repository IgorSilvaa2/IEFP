package demo_bd;

// Usar se for necessário testar a ligação na main
import java.sql.Connection;
import java.sql.SQLException;

public class Demo_BD {
    public static void main(String[] args) {
        /*
        try (Connection ligacao = Conector_BD.ligar())
        {
            //System.out.println("Ligação estabelecida!");
            AlunoDAO dao = new AlunoDAO();
            dao.insereAluno();
        } catch (SQLException e) {
            System.out.println("Erro na ligação: " + e.getMessage());
        }
        */
        
        // Abre a janela da listagem
        javax.swing.SwingUtilities.invokeLater(() -> {
            JanelaListagem listagem = new JanelaListagem();
            listagem.setVisible(true);
        });
        
    }
}
