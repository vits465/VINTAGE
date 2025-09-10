package com.example.version1;

import android.app.DatePickerDialog;
import android.app.TimePickerDialog;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.widget.EditText;
import android.widget.ImageButton;
import android.widget.ImageView;
import android.widget.Toast;

import androidx.annotation.Nullable;
import androidx.appcompat.app.AppCompatActivity;

import com.google.android.material.button.MaterialButton;
import com.example.version1.util.*;

import com.example.version1.api.*;
import com.example.version1.fragment.*;

import java.util.Calendar;

public class NegotiateActivity extends AppCompatActivity {

    private EditText etQuestion, etPrice, etDate, etTime,etMeeting;
    private MaterialButton btnSubmit;

    ImageButton btnBack;

    @Override
    protected void onCreate(@Nullable Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_negotiation); // Replace with your actual layout XML

        // Initialize views
        etQuestion = findViewById(R.id.etQuestion);
        etPrice = findViewById(R.id.etPrice);
        etDate = findViewById(R.id.etDate);
        etTime = findViewById(R.id.etTime);
        btnSubmit = findViewById(R.id.btnSubmitRequest);
        etMeeting = findViewById(R.id.etMeeting);
        btnBack = findViewById(R.id.btnBack);

        btnBack.setOnClickListener(v -> {
            Intent intent = new Intent(NegotiateActivity.this, HomeFragment.class);
            startActivity(intent);
            finish();
        });

        setupDatePicker();
        setupTimePicker();
        btnSubmit.setOnClickListener(v -> {
            SharedPreferences sharedPreferences = getSharedPreferences(ConstantData.SP_NAME, MODE_PRIVATE);

            String uid = sharedPreferences.getString(ConstantData.KEY_USER_ID, "0");
            String cid = "0";

            String desc = etQuestion.getText().toString();
            String price = etPrice.getText().toString();
            String meeting_place = etMeeting.getText().toString();
            String date = etDate.getText().toString();
            String time = etTime.getText().toString();

            if(desc.isEmpty() || price.isEmpty() || meeting_place.isEmpty()){
                Toast.makeText(this, "Please fill all fields", Toast.LENGTH_SHORT).show();
            }else{
                new NegoApi().add(this,uid,cid,desc,price,meeting_place,date,time);
            }
        });
    }

    private void setupDatePicker() {
        etDate.setOnClickListener(v -> {
            Calendar calendar = Calendar.getInstance();
            new DatePickerDialog(NegotiateActivity.this, (view, year, month, dayOfMonth) -> {
                String selectedDate = dayOfMonth + "/" + (month + 1) + "/" + year;
                etDate.setText(selectedDate);
            },
                    calendar.get(Calendar.YEAR),
                    calendar.get(Calendar.MONTH),
                    calendar.get(Calendar.DAY_OF_MONTH)).show();
        });
    }

    private void setupTimePicker() {
        etTime.setOnClickListener(v -> {
            Calendar calendar = Calendar.getInstance();
            new TimePickerDialog(NegotiateActivity.this, (view, hourOfDay, minute) -> {
                String selectedTime = String.format("%02d:%02d", hourOfDay, minute);
                etTime.setText(selectedTime);
            },
                    calendar.get(Calendar.HOUR_OF_DAY),
                    calendar.get(Calendar.MINUTE),
                    true).show();
        });
    }

    private void setupSubmitButton() {

    }



    private void processNegotiationRequest() {
        // Add your processing logic here
        SharedPreferences sharedPreferences = getSharedPreferences(ConstantData.SP_NAME, MODE_PRIVATE);

        String uid = sharedPreferences.getString(ConstantData.KEY_USER_ID, "0");
        String cid = "0";

        String desc = etQuestion.getText().toString();
        String price = etPrice.getText().toString();
        String meeting_place = etMeeting.getText().toString();
        String date = etDate.getText().toString();
        String time = etTime.getText().toString();

        if(desc.isEmpty() || price.isEmpty() || meeting_place.isEmpty()){
                Toast.makeText(this, "Please fill all fields", Toast.LENGTH_SHORT).show();
        }else{
                new NegoApi().add(this,uid,cid,desc,price,meeting_place,date,time);
        }


    }
}