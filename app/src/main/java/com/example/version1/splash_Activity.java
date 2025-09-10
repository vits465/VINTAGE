package com.example.version1;

import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.os.Handler;
import android.view.View;
import android.widget.VideoView;
import androidx.appcompat.app.AppCompatActivity;
import com.google.android.material.button.MaterialButton;
import com.google.android.material.progressindicator.CircularProgressIndicator;
import com.example.version1.*;


public class splash_Activity extends AppCompatActivity {

    private MaterialButton btn;
    private VideoView videoView;
    private CircularProgressIndicator progressBar;
    private final Handler handler = new Handler();
    private final int SPLASH_DELAY = 5000; // 3 seconds

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_splash);

        initializeViews();
        setupVideoPlayer();
        setupButton();
        startSplashTimer();
    }

    private void initializeViews() {
        videoView = findViewById(R.id.v);
        btn = findViewById(R.id.btn);
        progressBar = findViewById(R.id.progressBar);
    }

    private void setupVideoPlayer() {
        try {
            Uri videoUri = Uri.parse("android.resource://" + getPackageName() + "/" + R.raw.v);
            videoView.setVideoURI(videoUri);

            videoView.setOnPreparedListener(mp -> {
                progressBar.hide();
                videoView.start();
            });

            videoView.setOnCompletionListener(mp -> navigateToNextScreen());

        } catch (Exception e) {
            progressBar.hide();
            navigateToNextScreen();
        }
    }

    private void setupButton() {
        btn.setVisibility(View.GONE);
        btn.setAlpha(0f);

        // Show button with animation after 1.5 seconds
        handler.postDelayed(() -> {
            btn.setVisibility(View.VISIBLE);
            btn.animate().alpha(1f).setDuration(5000).start();
        }, 4000);

        btn.setOnClickListener(v -> {
            handler.removeCallbacksAndMessages(null);
            navigateToNextScreen();
        });
    }

    private void startSplashTimer() {
        handler.postDelayed(this::navigateToNextScreen, SPLASH_DELAY);
    }

    private void navigateToNextScreen() {
        startActivity(new Intent(splash_Activity.this, first_anim.class));
        overridePendingTransition(R.anim.fade_in, R.anim.fade_out);
        finish();
    }

    @Override
    protected void onDestroy() {
        handler.removeCallbacksAndMessages(null);
        super.onDestroy();
    }
}