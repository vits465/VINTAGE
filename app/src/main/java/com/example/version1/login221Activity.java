package com.example.version1;

import android.annotation.SuppressLint;
import android.content.Intent;
import android.os.Bundle;
import android.view.WindowManager;
import android.view.animation.Animation;
import android.view.animation.AnimationUtils;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ImageButton;
import android.widget.ImageView;
import android.widget.TextView;
import com.example.version1.api.*;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

public class login221Activity extends AppCompatActivity {

    //button
    Button login_btn;

    ImageButton btnBack;
    // varibales
    EditText login_name,login_pwd;
    TextView txtSingup,txtFPass;
    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        getWindow().setFlags(WindowManager.LayoutParams.FLAG_FULLSCREEN,WindowManager.LayoutParams.FLAG_FULLSCREEN);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_login221);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        //hooks
        login_btn =findViewById(R.id.login_btn);
        login_name =findViewById(R.id.login_name);
        login_pwd=findViewById(R.id.login_pwd);
        txtSingup=findViewById(R.id.txtSignup);
        txtFPass=findViewById(R.id.txtFPass);
        btnBack = findViewById(R.id.btnBack);

        btnBack.setOnClickListener(view -> {
            Intent intent = new Intent(login221Activity.this, SingupActivity.class);
            startActivity(intent);
            finish();
        });

        //btnredirect
        login_btn.setOnClickListener(v -> {

           new Login_Register_Api().Login(login221Activity.this,login_pwd.getText().toString(),login_name.getText().toString());
            });
        txtSingup.setOnClickListener(view -> {
            Intent intent=new Intent(login221Activity.this, SingupActivity.class);
            startActivity(intent);
            finish();
        });
    }
}