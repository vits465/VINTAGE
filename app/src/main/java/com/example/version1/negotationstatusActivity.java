package com.example.version1;

import android.annotation.SuppressLint;
import android.os.Bundle;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.version1.model.NegoModel;

public class negotationstatusActivity extends AppCompatActivity {
    TextView carName,requestDate,tv_price,statusLabel;
    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_negotationstatus);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
        carName=findViewById(R.id.carName);
        requestDate=findViewById(R.id.requestDate);
        tv_price=findViewById(R.id.tv_price);
        statusLabel=findViewById(R.id.statusLabel);


        NegoModel input = (NegoModel) getIntent().getSerializableExtra("negoModel");

        carName.setText(input.getDesc());
        tv_price.setText(input.getPrice());
        statusLabel.setText(input.getStatus());
        requestDate.setText(input.getDate());


    }
}