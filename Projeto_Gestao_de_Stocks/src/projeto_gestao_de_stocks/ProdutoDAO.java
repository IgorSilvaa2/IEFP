package projeto_gestao_de_stocks;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.SQLException;
import java.sql.ResultSet;
import java.util.ArrayList;

public class ProdutoDAO {

    //METODO PARA INSERIR PRODUTO
    /*Metodo que recebe um objeto do tipo produto(aonde tem os dados), guarda a instrução sql(INSERT) em uma variavel
    do tipo string aonde os '?' sao  parametros que serao preenchidos.*/
    public boolean inserirProduto(Produto p) {
        String sql = """
    INSERT INTO produtos (nome, descricao, preco,quantidade)
    VALUES (?, ?, ?,?)
    """;

        // Estabelece uma ligação à base de dados através do método ligar().
        // Prepara a instrução SQL através do método prepareStatement().
        try (Connection con = LigacaoBD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            // Substitui o primeiro parâmetro (?) pelo nome guardado no objeto a usando get().
            ps.setString(1, p.getNome());

            // Substitui o segundo parâmetro (?) ... com get().
            ps.setString(2, p.getDescricao());

            // Substitui o terceiro parâmetro (?) ... com get()
            ps.setDouble(3, p.getPreco());

            // Substitui o quarto parâmetro (?) ... com get()
            ps.setInt(4, p.getQuantidade());

            // Executa a instrução SQL na base de dados e retorna a quantidade de registos afetados.
            // Esse valor é guardado na variável linhas.
            int linhas = ps.executeUpdate();

            //verifica e devolve true ou false para dizer o optionPane se foi ou nao
            if (linhas > 0) {
                // Apresenta a quantidade de registos inseridos.
                System.out.println(linhas + " registo inserido.");
                return true;
            } else {
                return false;
            }
        } catch (SQLException e) {

            // Caso ocorra um erro durante a operação na base de dados,
            // apresenta a mensagem correspondente à exceção.
            System.out.println("Erro ao inserir na base de dados: " + e.getMessage());
            return false;
        }

    }
    // METODO PARA LISTAR PRODUTO

    public ArrayList<Produto> listarProdutos() {
        ArrayList<Produto> lista = new ArrayList<>();

        String sql = "SELECT * FROM produtos";

        try (Connection con = LigacaoBD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            // Executa a instrução SQL na base de dados e devolve os dados encontrados na consulta
            ResultSet rs = ps.executeQuery();

            while (rs.next()) {
                int id = rs.getInt("id");
                String nome = rs.getString("nome");
                String descricao = rs.getString("descricao");
                double preco = rs.getDouble("preco");
                int quantidade = rs.getInt("quantidade");

                Produto recebe = new Produto(id, nome, descricao, preco, quantidade);
                lista.add(recebe);
            }

        } catch (SQLException e) {

            System.out.println("Erro ao consultar a base de dados: " + e.getMessage());
        }
        return lista;
    }

    // METODO PARA PESQUISAR PRODUTO
    public Produto pesquisarProduto(int id) throws SQLException {

        String sql = "SELECT * FROM produtos WHERE id = ?";

        try (Connection con = LigacaoBD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            ps.setInt(1, id);

            // Executa a instrução SQL na base de dados e devolve os dados encontrados na consulta
            ResultSet rs = ps.executeQuery();

            //serve para avançar para o próximo registo encontrado na consulta SQL e verificar se esse registo existe.
            if (rs.next()) {
                String nome = rs.getString("nome");
                String descricao = rs.getString("descricao");
                double preco = rs.getDouble("preco");
                int quantidade = rs.getInt("quantidade");

                Produto recebe = new Produto(id, nome, descricao, preco, quantidade);
                return recebe;
            }

        } catch (SQLException e) {
            throw e;
        }
        return null;

    }

    // METODO PARA ALTERAR PRODUTO
    public boolean alterarProduto(Produto p) {
        String sql = "UPDATE produtos "
                + "SET nome = ?, descricao = ?,preco=?, quantidade=? "
                + "WHERE id =?";

        try (Connection con = LigacaoBD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            //preenchendo os 5 parametros para a instrução 
            ps.setString(1, p.getNome());

            ps.setString(2, p.getDescricao());

            ps.setDouble(3, p.getPreco());

            ps.setInt(4, p.getQuantidade());

            ps.setInt(5, p.getId());

            // Executa a instrução SQL na base de dados e retorna a quantidade de registos alterados.
            // Esse valor é guardado na variável linhas.
            int linhas = ps.executeUpdate();

            //verifica e devolve true ou false para dizer o optionPane se foi ou nao
            if (linhas > 0) {
                // Apresenta a quantidade de registos alterados.
                System.out.println(linhas + " registo alterado.");
                return true;
            } else {
                return false;
            }
        } catch (SQLException e) {

            System.out.println("Erro ao alterar a base de dados: " + e.getMessage());
        }
        return false;
    }

    // METODO PARA ELIMINAR PRODUTO
    public boolean eliminarProduto(int id) {
        String sql = "DELETE FROM produtos WHERE id =?";

        try (Connection con = LigacaoBD.ligar(); PreparedStatement ps = con.prepareStatement(sql)) {

            ps.setInt(1, id);

            int linhas = ps.executeUpdate();

            //verifica e devolve true ou false para dizer o optionPane se foi ou nao
            if (linhas > 0) {
                // Apresenta a quantidade de registos deletados.
                System.out.println(linhas + " registo deeletado.");
                return true;
            } else {
                return false;
            }
        } catch (SQLException e) {

            System.out.println("Erro ao deletar a base de dados: " + e.getMessage());
        }
        return false;
    }
}
