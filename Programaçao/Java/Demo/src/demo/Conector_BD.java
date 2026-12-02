package demo;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;

public class Conector_BD {

    private static final String URL
            = "jdbc:mysql://localhost:3306/bd_escola";

    private static final String USER = "root";
    private static final String PASSWORD = "";

    public static Connection ligar() throws SQLException {
        return DriverManager.getConnection(
                URL, USER, PASSWORD
        );
    }

}
