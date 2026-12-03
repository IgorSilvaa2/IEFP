// Define o pacote ao qual esta classe pertence.
package demo;

// Representa uma ligação estabelecida com a base de dados.
import java.sql.Connection;

// Permite estabelecer uma ligação com a base de dados.
import java.sql.DriverManager;

// Permite tratar exceções relacionadas com operações SQL.
import java.sql.SQLException;

public class Conector_BD {

    // Define o endereço da base de dados.
    // jdbc:mysql -> Tipo de ligação e sistema de base de dados.
    // localhost -> Servidor localizado no próprio computador.
    // 3306 -> Porta padrão do MySQL.
    // bd_escola -> Nome da base de dados.
    private static final String URL
            = "jdbc:mysql://localhost:3306/bd_escola";

    // Define o nome do utilizador da base de dados.
    private static final String USER = "root";

    // Define a palavra-passe do utilizador da base de dados.
    // Neste caso, a palavra-passe está vazia.
    private static final String PASSWORD = "";

    // Método responsável por estabelecer a ligação à base de dados.
    // Connection indica o tipo de objeto que o método retorna.
    // static permite chamar o método sem criar um objeto da classe.
    // throws SQLException permite propagar possíveis erros SQL
    // para o local onde o método é chamado.
    public static Connection ligar() throws SQLException {

        // Estabelece e retorna uma ligação à base de dados,
        // utilizando o endereço, o utilizador e a palavra-passe.
        return DriverManager.getConnection(
                URL, USER, PASSWORD
        );
    }

}