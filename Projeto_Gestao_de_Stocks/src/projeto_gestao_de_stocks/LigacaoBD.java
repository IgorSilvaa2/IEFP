package projeto_gestao_de_stocks;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;

public class LigacaoBD {

    // Endereço da base de dados
    private static final String URL = "jdbc:mysql://localhost:3306/gestao_stocks";

    // Usuario do MySQL
    private static final String USER = "root";
    private static final String PASSWORD = "";

    // Faz a ligação com a base de dados e trata um possivel erro com SQLException
    public static Connection ligar() throws SQLException {

        return DriverManager.getConnection(URL, USER, PASSWORD);

    }
}
