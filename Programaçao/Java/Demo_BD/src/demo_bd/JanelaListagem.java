
package demo_bd;

import java.awt.BorderLayout;
import java.awt.FlowLayout;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;
import javax.swing.*;
import java.sql.SQLException;
import java.sql.Connection;
import java.sql.PreparedStatement;
import java.util.List;

import javax.swing.table.DefaultTableModel;

public class JanelaListagem extends JFrame {
    
    // Objeto necessário para invocar todos os métodos CRUD
    private AlunoDAO dao = new AlunoDAO();
    
    private JTable tabela;
    private DefaultTableModel modelo;

    public JanelaListagem() {

        setTitle("Gestão de Alunos");
        setSize(700, 400);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null); // Centrar a Frame

        // Criar modelo da tabela
        modelo = new DefaultTableModel(new Object[]{"ID", "Nome", "Email", "Idade"}, 0) {
            @Override
            // O método isCellEditable() pertence à classe DefaultTableModel
            // e permite definir se as células de uma JTable podem ou não
            // ser editadas pelo utilizador.
            public boolean isCellEditable(int row, int column) {
                return false;
            }
        };

        // Criar JTable
        tabela = new JTable(modelo);

        // Adicionar tabela à janela, com barra de scroll e centrada com BorderLayout
        add(new JScrollPane(tabela), BorderLayout.CENTER);
        
/* // **** Implementar a seguir
        // Painel dos botões
        JPanel painelBotoes = new JPanel(new FlowLayout());

        JButton btnAdicionar = new JButton("Adicionar");
        JButton btnEditar = new JButton("Editar");
        JButton btnEliminar = new JButton("Eliminar");

        painelBotoes.add(btnAdicionar);
        painelBotoes.add(btnEditar);
        painelBotoes.add(btnEliminar);

        add(painelBotoes, BorderLayout.SOUTH);

        // Eventos dos botões
        btnAdicionar.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                adicionar();
            }
        });

        btnEditar.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                editar();
            }
        });

        btnEliminar.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                eliminar();
            }
        });
 */       
        // Carregar dados da base de dados
        listarAlunos();
    }

    private void listarAlunos() {
        try {
            modelo.setRowCount(0);
            List<Aluno> alunos = dao.listarAlunos();

            for (Aluno aluno : alunos) {

                modelo.addRow(new Object[]{
                    aluno.getId(),
                    aluno.getNome(),
                    aluno.getEmail(),
                    aluno.getIdade()
                });
            }

        } catch (SQLException e) {

            JOptionPane.showMessageDialog(this,
                "Erro ao listar alunos: " + e.getMessage());
        }
    }

    // Para implementar ainda 
    private void adicionar() {
        throw new UnsupportedOperationException("Não implementado.");
    }

    private void editar() {
        throw new UnsupportedOperationException("Não implementado."); 
    }

    private void eliminar() {
        throw new UnsupportedOperationException("Não implementado.");
    }
}
