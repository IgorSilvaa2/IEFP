package demo;

import java.sql.Connection;
import java.sql.SQLException;
import java.io.PrintStream;
import java.nio.charset.StandardCharsets;
import java.util.Scanner;

public class Demo {

    public static void main(String[] args) {
        System.setOut(new PrintStream(System.out, true, StandardCharsets.UTF_8));
        try (Connection ligacao = Conector_BD.ligar()) {
            System.out.println("Ligação estabelecida!");

        } catch (SQLException e) {
            System.out.println("Erro na ligação: " + e.getMessage());
        }

        Scanner Entrada = new Scanner(System.in);
        Aluno a = new Aluno();

        System.out.println("Digite o nome do Aluno: ");
        a.setNome(Entrada.nextLine());

        System.out.println("Digite o Email do Aluno: ");
        a.setEmail(Entrada.nextLine());

        System.out.println("Digite a Idade do Aluno: ");
        a.setIdade(Integer.parseInt(Entrada.nextLine()));

        AlunoDAO inserir = new AlunoDAO();
        inserir.InserirAluno(a);
    }

}
