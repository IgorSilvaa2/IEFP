// Define o pacote ao qual esta classe pertence.
package demo;

// Importa a classe responsável pela ligação à base de dados.
import java.sql.Connection;

// Permite tratar erros relacionados com a base de dados.
import java.sql.SQLException;

// Permite configurar a saída de texto na consola.
import java.io.PrintStream;

// Permite utilizar a codificação UTF-8.
import java.nio.charset.StandardCharsets;

// Permite receber dados introduzidos pelo utilizador.
import java.util.Scanner;

public class Demo {

    // Método principal: é onde começa a execução do programa.
    public static void main(String[] args) {

        // Configura a saída da consola para UTF-8,
        // permitindo apresentar corretamente acentos e caracteres especiais.
        System.setOut(new PrintStream(System.out, true, StandardCharsets.UTF_8));

        // Cria um objeto Scanner para ler os dados introduzidos pelo teclado.
        Scanner entrada = new Scanner(System.in);

        // Tenta estabelecer uma ligação com a base de dados,
        // utilizando o método ligar() da classe Conector_BD.
        // A ligação é fechada automaticamente no final do try.
        try (Connection ligacao = Conector_BD.ligar()) {

            // Apresenta uma mensagem caso a ligação seja estabelecida.
            System.out.println("Ligação estabelecida!");

            // Cria um objeto da classe Aluno, onde serão guardados
            // temporariamente os dados do aluno.
            Aluno a = new Aluno();

            // Solicita o nome do aluno.
            System.out.println("Digite o nome do Aluno: ");

            // Lê uma linha de texto e guarda o nome no objeto a,
            // através do método setNome().
            a.setNome(entrada.nextLine());

            // Solicita o email do aluno.
            System.out.println("Digite o Email do Aluno: ");

            // Lê e guarda o email no objeto a.
            a.setEmail(entrada.nextLine());

            // Solicita a idade do aluno.
            System.out.println("Digite a Idade do Aluno: ");

            // Lê a idade como texto (String).
            // Integer.parseInt() converte esse texto num número inteiro (int).
            // setIdade() guarda o número inteiro no objeto a.
            a.setIdade(Integer.parseInt(entrada.nextLine()));

            // Cria um objeto da classe AlunoDAO,
            // responsável pelas operações dos alunos na base de dados.
            AlunoDAO inserir = new AlunoDAO();

            // Chama o método inserirAluno() e envia o objeto a,
            // que contém o nome, o email e a idade do aluno,
            // para realizar a inserção na base de dados.
            inserir.inserirAluno(a);

        } catch (SQLException e) {

            // Caso ocorra um erro SQL, apresenta a mensagem desse erro.
            System.out.println("Erro na ligação: " + e.getMessage());
        } catch (NumberFormatException e) {

            // Trata erros na conversão de texto para número inteiro.
            System.out.println("A idade deve ser um número inteiro.");
        } finally {

            // Fecha o Scanner independentemente de ocorrer um erro.
            entrada.close();
        }

    }

}
