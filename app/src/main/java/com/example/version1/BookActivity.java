package com.example.version1;

import android.annotation.SuppressLint;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ImageButton;
import android.widget.ImageSwitcher;
import android.widget.ImageView;
import android.widget.TextView;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.bumptech.glide.Glide;
import com.example.version1.model.InputModel;
import com.example.version1.util.ConstantData;
import com.razorpay.Checkout;
import com.example.version1.api.OrderApi;
import com.razorpay.PaymentResultListener;

import org.json.JSONException;
import org.json.JSONObject;
import com.example.version1.fragment.*;

public class BookActivity extends AppCompatActivity implements PaymentResultListener {

    ImageView Oimg;
    ImageButton btnBack;
    double totamount;
    Button btnRentNow;
    String uid,pid;
    InputModel input;
    TextView TxtRename,TxtPrice,tvAmount,tvTotAmt,tvfees;
    EditText etAddress;

    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_book);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        Oimg=findViewById(R.id.Oimg);
        TxtPrice=findViewById(R.id.TxtPrice);
        TxtRename=findViewById(R.id.TxtRename);
        tvTotAmt=findViewById(R.id.tvTotAmt);
        tvAmount=findViewById(R.id.tvAmount);
        tvfees=findViewById(R.id.tvfees);
        btnRentNow=findViewById(R.id.btnRentNow);
        etAddress=findViewById(R.id.etAddress);
        btnBack=findViewById(R.id.btnBack);
        btnBack.setOnClickListener(v -> {
            Intent intent = new Intent(BookActivity.this, HomeFragment.class);
            startActivity(intent);
            finish();
        });


        SharedPreferences sp=getSharedPreferences(ConstantData.SP_NAME,MODE_PRIVATE);
        uid=sp.getString(ConstantData.KEY_USER_ID,"0");

         input = (InputModel) getIntent().getSerializableExtra("model");
        pid="0";

        TxtPrice.setText(input.getCar_price());
        TxtRename.setText(input.getCar_name());
        Glide.with(this).load(ConstantData.SERVER_ADDRESS_IMG1+input.getPic1()).into(Oimg);

        double fees=0.05;
         totamount=Double.parseDouble(input.getCar_price())*fees;
        totamount=totamount+Double.parseDouble(input.getCar_price());
        tvAmount.setText(input.getCar_price());
        tvfees.setText(fees+"");
        tvTotAmt.setText(totamount+"");
        btnRentNow.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                if (etAddress.getText().toString().trim().isEmpty()) {
                    Toast.makeText(BookActivity.this, "Enter Address", Toast.LENGTH_SHORT).show();
                } else {
                    openRazorPay();
                }
            }
        });




    }


    public void openRazorPay(){
        Checkout checkout = new Checkout();

        // set your id as below
        checkout.setKeyID("rzp_test_2XIIYuW16xxsLc");

        // set image
        checkout.setImage(R.mipmap.ic_launcher);

        // initialize json object
        JSONObject object = new JSONObject();
        try {
            // to put name
            object.put("name", "SOLEGLIDE");

            // put description
            object.put("description", "Test payment");

            // to set theme color
            object.put("theme.color", "#7954CA");

            // put the currency
            object.put("currency", "INR");

            // put amount
            object.put("amount", totamount*100);

            // put mobile number
            object.put("prefill.contact", "9998520104");

            // put email
            object.put("prefill.email", "kushkhakhiwala123@gmail.com");

            // open razorpay to checkout activity
            checkout.open(BookActivity.this, object);
        } catch (JSONException e) {
            e.printStackTrace();
        }
    }

    @Override
    public void onPaymentSuccess(String s) {
       new OrderApi().confirm(BookActivity.this,uid,pid,input.getCar_name(),input.getPic1(),input.getCar_price(),totamount+"","","","","online",etAddress.getText().toString().trim());
    }

    @Override
    public void onPaymentError(int i, String s) {
        Toast.makeText(this, "Paymetn error", Toast.LENGTH_SHORT).show();
    }
}