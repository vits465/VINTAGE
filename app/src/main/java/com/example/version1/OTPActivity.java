package com.example.version1;

import android.content.Intent;
import android.os.Bundle;
import android.text.Editable;
import android.text.TextWatcher;
import android.util.Log;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ImageButton;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.version1.util.ConstantData;

import java.io.IOException;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

import okhttp3.MediaType;
import okhttp3.OkHttpClient;
import okhttp3.Request;
import okhttp3.RequestBody;
import okhttp3.Response;

public class OTPActivity extends AppCompatActivity {

    EditText etOtp1,etOtp2,etOpt3,etOpt4;
    String username, password, email, mobileno,verificationId;

    ImageButton btnBack;
    Button btnotp;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_otpactivity);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
        etOtp1=findViewById(R.id.etOtp1);
        etOtp2=findViewById(R.id.etOtp2);
        etOpt3=findViewById(R.id.etOtp3);
        etOpt4=findViewById(R.id.etOtp4);
        btnotp=findViewById(R.id.btnotp);
        btnBack=findViewById(R.id.btnBack);
        btnBack.setOnClickListener(v-> {
            Intent intent = new Intent(OTPActivity.this, SingupActivity.class);
            startActivity(intent);
            finish();});
        username = getIntent().getStringExtra("username");
        password = getIntent().getStringExtra("password");
        email = getIntent().getStringExtra("email");
        mobileno = getIntent().getStringExtra("mobileno");
        verificationId= getIntent().getStringExtra("verificationId");

        etswicher();

        btnotp.setOnClickListener(v -> {
            if (isOtpValid()){
                String code=getOtp();
                verifyOTP(code);
            }else {
                Toast.makeText(this, "Please Enter Valid OTP ", Toast.LENGTH_SHORT).show();
            }

        });
}


    public void etswicher(){
        etOtp1.addTextChangedListener(new TextWatcher() {
            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {

            }

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {

            }

            @Override
            public void afterTextChanged(Editable s) {
                if (s != null){
                    if (s.length()== 1){
                        etOtp2.requestFocus();

                    }
                }

            }
        });
        etOtp2.addTextChangedListener(new TextWatcher() {
            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {

            }

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {

            }

            @Override
            public void afterTextChanged(Editable s) {
                if (s != null){
                    if (s.length()== 1){
                        etOpt3.requestFocus();

                    }
                }

            }
        });
        etOpt3.addTextChangedListener(new TextWatcher() {
            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {

            }

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {

            }

            @Override
            public void afterTextChanged(Editable s) {
                if (s != null){
                    if (s.length()== 1){
                        etOpt4.requestFocus();

                    }
                }

            }
        });
        etOpt4.addTextChangedListener(new TextWatcher() {
            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {

            }

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {

            }

            @Override
            public void afterTextChanged(Editable s) {


            }
        });

    }
    private boolean isOtpValid() {
        return !(etOtp1.getText().toString().trim().isEmpty() ||
                etOtp2.getText().toString().trim().isEmpty() ||
                etOpt3.getText().toString().trim().isEmpty() ||
                etOpt4.getText().toString().trim().isEmpty());
    }

    private String getOtp() {
        return etOtp1.getText().toString() +
                etOtp2.getText().toString() +
                etOpt3.getText().toString() +
                etOpt4.getText().toString();
    }
    public void verifyOTP(String code) {
        if (verificationId == null || verificationId.isEmpty()) {
            Toast.makeText(this, "Verification ID missing!", Toast.LENGTH_SHORT).show();
            return;
        }

        ExecutorService executor = Executors.newSingleThreadExecutor();
        executor.execute(() -> {
            OkHttpClient client = new OkHttpClient.Builder().build();
            MediaType mediaType = MediaType.parse("text/plain");
            RequestBody body = RequestBody.create(mediaType, "");

            Request request = new Request.Builder()
                    .url("https://cpaas.messagecentral.com/verification/v3/validateOtp?countryCode=91&mobileNumber=" +
                            mobileno + "&verificationId=" + verificationId + "&customerId="+ ConstantData.CUSTOMER_ID +"&code=" + code)
                    .method("GET", null)  // GET requests shouldn't have a body
                    .addHeader("authToken", ConstantData.AUTH_TOKEN )
                    .build();

            try {
                Response response = client.newCall(request).execute();
                if (response.isSuccessful()) {
                    runOnUiThread(() -> {
                        Toast.makeText(OTPActivity.this, "Verification successful", Toast.LENGTH_SHORT).show();
                        //pending register api

                        Intent intent = new Intent(OTPActivity.this, login221Activity.class);
                        startActivity(intent);
                        finish();
                    });
                } else {
                    runOnUiThread(() -> Toast.makeText(OTPActivity.this, "Invalid OTP. Try again!", Toast.LENGTH_SHORT).show());
                }
            } catch (IOException e) {
                Log.e("ERROR", e.getLocalizedMessage());
                runOnUiThread(() -> Toast.makeText(OTPActivity.this, "Network error! Try again.", Toast.LENGTH_SHORT).show());
            }
        });
    }
}