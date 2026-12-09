package projeto_gestao_de_stocks;


public class Main {

    public static void main(String[] args) {

        ProdutoDAO dao = new ProdutoDAO();
        Produto pesquisa = dao.pesquisarProduto(4);
        
        if (pesquisa != null) {
            System.out.println("Id: " + pesquisa.getId());
            System.out.println("Nome: " + pesquisa.getNome());
            System.out.println("Descricao: " + pesquisa.getDescricao());
            System.out.println("Preco: " + pesquisa.getPreco());
            System.out.println("Quantidade: " + pesquisa.getQuantidade());
        }else{
            System.out.println("Produto não encontrado ou erro na consulta");
        }
    }
}
