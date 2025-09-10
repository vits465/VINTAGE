package com.example.version1;
import com.denzcoskun.imageslider.constants.ScaleTypes;
import com.denzcoskun.imageslider.models.SlideModel;
import com.example.version1.model.*;
import com.example.version1.adapter.*;
import com.example.version1.util.*;
import com.example.version1.api.*;

import android.annotation.SuppressLint;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.widget.ImageButton;
import android.widget.ImageView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;
import com.example.version1.fragment.*;

import java.util.ArrayList;

public class OrderHistoryActivity extends AppCompatActivity {

    RecyclerView orderhistoryrcyl;
    ImageView tvimage;
    ImageButton btnBack;
    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_order_history);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
        orderhistoryrcyl=findViewById(R.id.orderhistoryrcyl);
        tvimage=findViewById(R.id.tvimage);
        btnBack=findViewById(R.id.btnBack);
        btnBack.setOnClickListener(v-> {
                    Intent intent = new Intent(OrderHistoryActivity.this, CartFragment.class);
                    startActivity(intent);
                    finish();
                });


        SharedPreferences sharedPreferences=getSharedPreferences(ConstantData.SP_NAME,MODE_PRIVATE);
        String uid=sharedPreferences.getString(ConstantData.KEY_USER_ID,"0");


        if(uid.equals("0")){
            Intent intent=new Intent(this,login221Activity.class);
            startActivity(intent);
        }else{
            new OrderApi().get_history(this,uid);

        }

    }

    public  void set(BookingOutputModel bookingModel){
        MyOrderAdapter myOrderAdapter=new MyOrderAdapter(bookingModel.getBooking(),this);
        orderhistoryrcyl.setLayoutManager(new LinearLayoutManager(this));
        orderhistoryrcyl.setAdapter(myOrderAdapter);

    }
}