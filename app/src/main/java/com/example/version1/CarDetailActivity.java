package com.example.version1;

import android.annotation.SuppressLint;
import android.content.Intent;
import android.os.Bundle;
import android.widget.Button;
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

import com.example.version1.BookingActivity;

import com.example.version1.model.*;
import com.example.version1.util.*;

import java.util.ArrayList;

public class CarDetailActivity extends AppCompatActivity {


    ImageSlider tvimages;
    ImageButton btnBack;
    TextView tvname,tvBrand,tvPrice,tvedition,tvengine,tv_speciality,tvold,tvcar_discount,tvcar_cid;
    Button btnAddToCart,btnNegotiate;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_car_detail);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });


        tvimages=findViewById(R.id.tvimages);
        tvBrand=findViewById(R.id.tvBrand);
        tvname=findViewById(R.id.tvname);
        btnAddToCart=findViewById(R.id.btnAddToCart);
        tvPrice=findViewById(R.id.tvPrice);
        tvcar_discount=findViewById(R.id.tvcar_discount);
        tvcar_cid=findViewById(R.id.tvcar_cid);
        tvedition=findViewById(R.id.tvedition);
        tvold=findViewById(R.id.tvold);
        tvengine=findViewById(R.id.tvengine);
        tv_speciality=findViewById(R.id.tv_speciality);
        btnNegotiate=findViewById(R.id.btnNegotiate);
        btnBack=findViewById(R.id.btnBack);

        btnBack.setOnClickListener(v->{
            Intent intent = new Intent(CarDetailActivity.this, bnvActivity.class);
            startActivity(intent);
            finish();
        });



        InputModel input = (InputModel) getIntent().getSerializableExtra("model");



        tvBrand.setText(input.getSpeciality());
        tvname.setText(input.getCar_name());
        tvPrice.setText("₹."+input.getCar_price());
        tvold.setText(input.getOld_year());
        tv_speciality.setText(input.getCar_desc());
        tvedition.setText(input.getLimited_edition());
        tvengine.setText(input.getEngine());
        tvcar_discount.setText(input.getCar_discount());
        tvcar_cid.setText(input.getId());
        tvcar_cid.setText(input.getId());


        btnAddToCart.setOnClickListener(v -> {
            Intent intent = new Intent(CarDetailActivity.this, BookActivity.class);
            intent.putExtra("model",input);
            startActivity(intent);
        });

        btnNegotiate.setOnClickListener(v->{
            Intent intent = new Intent(CarDetailActivity.this, NegotiateActivity.class);
            intent.putExtra("model",input);
            intent.putExtra("cid",input.getC_Id());
            startActivity(intent);



        });



        ArrayList<SlideModel> slideModels=new ArrayList<>();
        slideModels.add(new SlideModel(ConstantData.SERVER_ADDRESS_IMG1+input.getPic1(), ScaleTypes.FIT));
        slideModels.add(new SlideModel(ConstantData.SERVER_ADDRESS_IMG1+input.getPic2(), ScaleTypes.FIT));
        slideModels.add(new SlideModel(ConstantData.SERVER_ADDRESS_IMG1+input.getPic3(), ScaleTypes.FIT));
        slideModels.add(new SlideModel(ConstantData.SERVER_ADDRESS_IMG1+input.getPic4(), ScaleTypes.FIT));



        tvimages.setImageList(slideModels);




    }
}