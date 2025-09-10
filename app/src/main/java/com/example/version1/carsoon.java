package com.example.version1;

import android.content.Intent;
import android.os.Bundle;
import android.widget.ImageButton;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.denzcoskun.imageslider.ImageSlider;
import com.denzcoskun.imageslider.constants.ScaleTypes;
import com.denzcoskun.imageslider.models.SlideModel;
import com.example.version1.model.*;
import com.example.version1.model.InputModel;
import com.example.version1.model.SoonModel;
import com.example.version1.fragment.CartFragment;
import com.example.version1.util.ConstantData;

import java.util.ArrayList;

public class carsoon extends AppCompatActivity {

    TextView tv_car_name,tv_date,tv_price;
    ImageSlider tvimages;
    ImageButton btnBack;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_carsoon);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
        tv_car_name=findViewById(R.id.tv_car_name);
        tv_date=findViewById(R.id.tv_date);
        tv_price=findViewById(R.id.tv_price);
        tvimages=findViewById(R.id.tvimages);
        btnBack=findViewById(R.id.btnBack);
        btnBack.setOnClickListener(v->{
            Intent intent = new Intent(carsoon.this, bnvActivity.class);
            startActivity(intent);
            finish();
        });


        SoonModel input = (SoonModel) getIntent().getSerializableExtra("soonModel");

        tv_car_name.setText(input.getCar_name());
         tv_price.setText(input.getCar_price());
         tv_date.setText(input.getDate());

        ArrayList<SlideModel> slideModels=new ArrayList<>();
        slideModels.add(new SlideModel(ConstantData.SERVER_ADDRESS_IMG1+input.getCar_pic1(), ScaleTypes.FIT));
        slideModels.add(new SlideModel(ConstantData.SERVER_ADDRESS_IMG1+input.getCar_pic2(), ScaleTypes.FIT));



        tvimages.setImageList(slideModels);

    }
}