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
import com.example.version1.thankyouActivity;
import com.example.version1.model.OutputModel;
import com.example.version1.util.ConstantData;
import com.google.gson.Gson;

import java.util.HashMap;
import java.util.Map;

public class NegoApi {
    public  void add(Context context, String uid, String cid,String desc,String price, String meeting_place,String date,String time){


        String URL= ConstantData.NEGO_METHOD;

        RequestQueue requestQueue= Volley.newRequestQueue(context);
        StringRequest stringRequest=new StringRequest(Request.Method.POST, URL, new Response.Listener<String>() {
            @Override
            public void onResponse(String response) {
                try {
                    Gson gson=new Gson();
                    OutputModel p=gson.fromJson(response,OutputModel.class);
                    if (p.isStatus()) {
                        Toast.makeText(context,"success", Toast.LENGTH_SHORT).show();
                        Intent intent = new Intent(context, thankyouActivity.class);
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
                map.put("cid",cid);
                map.put("desc",desc);
                map.put("price",price);
                map.put("meeting_place",meeting_place);
                map.put("date",date);
                map.put("time",time);
                return  map;
            }
        };

        requestQueue.add(stringRequest);


    }

}
