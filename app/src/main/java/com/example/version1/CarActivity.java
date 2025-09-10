package com.example.version1;

import android.os.Bundle;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;
import  com.example.version1.model.InputModel;
import com.example.version1.adapter.*;

import java.util.ArrayList;

public class CarActivity extends AppCompatActivity {

    RecyclerView rcylCar;
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_car);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        ArrayList<InputModel> input_data= (ArrayList<InputModel>) getIntent().getSerializableExtra("cars");

        rcylCar=findViewById(R.id.rcylCar);

        rcylCar.setLayoutManager(new LinearLayoutManager(this));
        AdapterInput adapterInput=new AdapterInput(this,input_data);
        rcylCar.setAdapter(adapterInput);


    }
}