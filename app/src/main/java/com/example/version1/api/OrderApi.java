package com.example.version1.api;

import android.content.Context;
import android.content.Intent;
import android.widget.Toast;

import androidx.annotation.Nullable;

import com.android.volley.AuthFailureError;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;
import com.example.version1.login221Activity;
import com.example.version1.model.PersonOutputModel;
import com.example.version1.util.ConstantData;
import com.google.gson.Gson;

import java.util.HashMap;
import java.util.Map;
import com.example.version1.model.*;

import com.example.version1.*;

public class OrderApi {

    public  void confirm(Context context, String uid, String pid, String pname, String pic1, String amount, String tot_amount, String c_discounted_price, String date, String time, String c_o, String address){


        String URL= ConstantData.BOOK;

        RequestQueue requestQueue= Volley.newRequestQueue(context);
        StringRequest stringRequest=new StringRequest(Request.Method.POST, URL, new Response.Listener<String>() {
            @Override
            public void onResponse(String response) {
                try {
                    Gson gson=new Gson();
                    BookingOutputModel p=gson.fromJson(response,BookingOutputModel.class);
                    if (p.isStatus()) {
                       Intent intent=new Intent(context,thankyouActivity.class);
                       context.startActivity(intent);
                    }
                } catch (Exception e) {

                    Toast.makeText(context, "ERROR"+e.toString(), Toast.LENGTH_SHORT).show();
                }

            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {

                Toast.makeText(context, "SERVER ERROR", Toast.LENGTH_SHORT).show();
            }
        }){
            @Nullable
            @Override
            protected Map<String, String> getParams() throws AuthFailureError {
                HashMap<String,String> map=new HashMap<>();
               map.put("uid",uid);
               map.put("pid",pid);
               map.put("pname",pname);
               map.put("pic1",pic1);
               map.put("amount",amount);
               map.put("tot_amount",tot_amount);
               map.put("c_discount",c_discounted_price);
               map.put("date",date);
               map.put("time",time);
               map.put("c_o",c_o);
               map.put("address",address);




                return  map;
            }
        };

        requestQueue.add(stringRequest);


    }

    public  void get_history(Context context, String uid){


        String URL= ConstantData.GET_BOOK;

        RequestQueue requestQueue= Volley.newRequestQueue(context);
        StringRequest stringRequest=new StringRequest(Request.Method.POST, URL, new Response.Listener<String>() {
            @Override
            public void onResponse(String response) {
                try {
                    Gson gson=new Gson();
                    BookingOutputModel p=gson.fromJson(response,BookingOutputModel.class);
                    if (p.isStatus()) {
                        ((OrderHistoryActivity)context).set(p);
                    }
                } catch (Exception e) {

                    Toast.makeText(context, "ERROR"+e.toString(), Toast.LENGTH_SHORT).show();
                }

            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {

                Toast.makeText(context, "SERVER ERROR", Toast.LENGTH_SHORT).show();
            }
        }){
            @Nullable
            @Override
            protected Map<String, String> getParams() throws AuthFailureError {
                HashMap<String,String> map=new HashMap<>();
                map.put("uid",uid);




                return  map;
            }
        };

        requestQueue.add(stringRequest);


    }

}
