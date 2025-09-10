package com.example.version1;

import android.os.Bundle;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.bumptech.glide.Glide;

import com.example.version1.model.*;
import com.example.version1.util.*;

public class BookingActivity extends AppCompatActivity {

    ImageView Oimg;
    TextView TxtRename,TxtPrice,tvAmount,tvTotAmt,tvfees;
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
//        EdgeToEdge.enable(this);
        setContentView(R.layout.row_booking);

        Oimg=findViewById(R.id.Oimg);
        TxtPrice=findViewById(R.id.TxtPrice);
        TxtRename=findViewById(R.id.TxtRename);
        tvTotAmt=findViewById(R.id.tvTotAmt);
        tvAmount=findViewById(R.id.tvAmount);
        tvfees=findViewById(R.id.tvfees);



        InputModel input = (InputModel) getIntent().getSerializableExtra("model");
        TxtPrice.setText(input.getCar_price());
        TxtRename.setText(input.getCar_name());
        Glide.with(this).load(ConstantData.SERVER_ADDRESS_IMG1+input.getPic1()).into(Oimg);

        double fees=0.05;
        double totamount=Double.parseDouble(input.getCar_price())*fees;
        totamount=totamount+fees;
        tvAmount.setText(input.getCar_price());
        tvfees.setText(fees+"");
        tvTotAmt.setText(totamount+"");


    }
}