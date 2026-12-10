package com.example.xmlatividade18

// Importações necessárias para a aplicação
import android.os.Bundle
import android.content.Intent
import android.media.MediaPlayer
import android.net.Uri
import android.widget.Button
import android.widget.ImageView
import android.widget.VideoView
import android.widget.MediaController
import android.widget.Toast
import androidx.activity.enableEdgeToEdge
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AppCompatActivity
import androidx.core.view.ViewCompat
import androidx.core.view.WindowInsetsCompat

class MainActivity : AppCompatActivity() {

    // Leitor de áudio.
    // É declarado fora do onCreate para também
    // poder ser utilizado no onDestroy.
    private var mediaPlayer: MediaPlayer? = null

    override fun onCreate(savedInstanceState: Bundle?) {

        // ==========================================
        // 1. INICIALIZAÇÃO DA ACTIVITY
        // ==========================================

        super.onCreate(savedInstanceState)
        enableEdgeToEdge()

        // Carrega a interface criada no XML.
        setContentView(R.layout.activity_main)


        // ==========================================
        // 2. LIGAÇÃO DOS COMPONENTES XML AO KOTLIN
        // ==========================================

        // Componentes da imagem
        val btnImagem = findViewById<Button>(R.id.btnImagem)
        val imgSelecionada = findViewById<ImageView>(R.id.imgSelecionada)

        // Componentes do áudio
        val btnTocarMusica = findViewById<Button>(R.id.btnTocarMusica)
        val btnPausarMusica = findViewById<Button>(R.id.btnPausarMusica)

        // Componentes do vídeo
        val videoView = findViewById<VideoView>(R.id.videoView)
        val btnTocarVideo = findViewById<Button>(R.id.btnTocarVideo)
        val btnPausarVideo = findViewById<Button>(R.id.btnPausarVideo)


        // ==========================================
        // 3. SELECIONAR IMAGEM DA GALERIA
        // ==========================================

        // Registra um mecanismo para receber o resultado da seleção de uma imagem.

        val selecionarImagem = registerForActivityResult(
            ActivityResultContracts.StartActivityForResult()
        ) { resultado ->

            // Verifica se a seleção foi bem-sucedida.
            if (resultado.resultCode == RESULT_OK) {

                // Obtém a URI da imagem selecionada.
                val uri = resultado.data?.data

                // Verifica se a URI existe.
                if (uri != null) {

                    // Apresenta a imagem no ImageView.
                    imgSelecionada.setImageURI(uri)
                }
            }
        }

        // Evento executado ao clicar em Escolher Imagem.
        btnImagem.setOnClickListener {

            Toast.makeText(
                this,
                "Escolha uma imagem",
                Toast.LENGTH_SHORT
            ).show()

            // Cria uma Intent para selecionar conteúdo.
            val intent = Intent(Intent.ACTION_GET_CONTENT)

            // Permite selecionar apenas imagens.
            intent.type = "image/*"

            // Abre o seletor e aguarda o resultado.
            selecionarImagem.launch(intent)
        }


        // ==========================================
        // 4. REPRODUÇÃO DE ÁUDIO
        // ==========================================

        // Cria o MediaPlayer utilizando o guardado na pasta res/raw.

        mediaPlayer = MediaPlayer.create(this, R.raw.fuuuh)

        // Inicia ou retoma a reprodução da música.
        btnTocarMusica.setOnClickListener {
            mediaPlayer?.start()
        }

        // Pausa a reprodução da música.
        btnPausarMusica.setOnClickListener {
            mediaPlayer?.pause()
        }


        // ==========================================
        // 5. REPRODUÇÃO DE VÍDEO
        // ==========================================

        // Cria a URI do vídeo guardado em res/raw.
        val videoUri = Uri.parse(
            "android.resource://$packageName/${R.raw.video}"
        )

        // Carrega o ficheiro no VideoView.
        videoView.setVideoURI(videoUri)

        // Cria os controlos automáticos de reprodução.
        val controlador = MediaController(this)

        // Define a referência visual do controlador.
        controlador.setAnchorView(videoView)

        // Associa o controlador ao VideoView.
        videoView.setMediaController(controlador)

        // Inicia ou retoma a reprodução do vídeo.
        btnTocarVideo.setOnClickListener {
            videoView.start()
        }

        // Pausa a reprodução do vídeo.
        btnPausarVideo.setOnClickListener {
            videoView.pause()
        }

        // Evento executado quando o vídeo termina.
        videoView.setOnCompletionListener {

            Toast.makeText(
                this,
                "O vídeo terminou!",
                Toast.LENGTH_SHORT
            ).show()
        }


        // ==========================================
        // 6. AJUSTE DAS BARRAS DO SISTEMA
        // ==========================================

        // Evita que os componentes fiquem escondidos atrás das barras do sistema Android.

        ViewCompat.setOnApplyWindowInsetsListener(
            findViewById(R.id.main)
        ) { v, insets ->

            val systemBars = insets.getInsets(
                WindowInsetsCompat.Type.systemBars()
            )

            v.setPadding(
                systemBars.left,
                systemBars.top,
                systemBars.right,
                systemBars.bottom
            )

            insets
        }
    }


    // ==========================================
    // 7. DESTRUIÇÃO DA ACTIVITY
    // ==========================================

    // Executado quando a Activity é destruída.
    override fun onDestroy() {

        // Liberta os recursos utilizados pelo MediaPlayer.
        mediaPlayer?.release()

        // Remove a referência ao leitor de áudio.
        mediaPlayer = null

        super.onDestroy()
    }
}