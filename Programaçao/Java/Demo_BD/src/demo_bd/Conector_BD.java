package demo_bd;

import java.sql.Connection;
import java.sql.SQLException;
import java.sql.DriverManager;

public class Conector_BD {

    private static final String URL
            = "jdbc:mysql://localhost:3306/bd_escola_java";
    private static final String USER = "root";
    private static final String PASSWORD = "";

    public static Connection ligar() throws SQLException {
        return DriverManager.getConnection(
                URL, USER, PASSWORD
        );
    }
}
