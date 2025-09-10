package com.example.version1;

import android.annotation.SuppressLint;
import android.content.Intent;
import android.os.Bundle;
import android.widget.Button;
import android.widget.ImageButton;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import com.example.version1.fragment.ProfileFragment;
import androidx.core.view.WindowInsetsCompat;

public class activity_termcondition extends AppCompatActivity {
    Button btnAgree;
    ImageButton btnBack;
    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_termcondition);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
        btnAgree = findViewById(R.id.btnAgree);
        btnBack = findViewById(R.id.btnBack);
        btnBack.setOnClickListener(view -> {
            Intent intent = new Intent(activity_termcondition.this, bnvActivity.class);
            startActivity(intent);
            finish();
        });
        btnAgree.setOnClickListener(view -> {
            Toast.makeText(this, "Submited", Toast.LENGTH_SHORT).show();
        });
    }
}