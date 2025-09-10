package com.example.version1.adapter;

import android.content.Context;
import android.view.LayoutInflater;
import com.example.version1.model.*;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;
import com.example.version1.R;

import androidx.annotation.NonNull;
import androidx.cardview.widget.CardView;
import androidx.core.content.ContextCompat;
import androidx.core.content.res.ResourcesCompat;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;
import com.transferwise.sequencelayout.SequenceLayout;
import com.transferwise.sequencelayout.SequenceStep;
//import com.shuhart.stepview.StepView;

import java.util.ArrayList;
import java.util.List;



public class MyOrderAdapter  extends RecyclerView.Adapter<MyOrderAdapter.CartViewHolder> {
    List<BookingModel> orderModels;
    ArrayList<String> steps;
    Context context;

    public MyOrderAdapter(List<BookingModel> orderModels, Context context) {
        this.orderModels = orderModels;
        this.context = context;
        steps=new ArrayList<>();
        steps.add("Order Placed");
        steps.add("Dispatched");
        steps.add("Shipping");
        steps.add("Delivered");

    }

    @NonNull
    @Override
    public CartViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        LayoutInflater layoutInflater = LayoutInflater.from(parent.getContext());
        View view = layoutInflater.inflate(R.layout.rawmyorder, parent, false);
        CartViewHolder cartViewHolder = new CartViewHolder(view);
        return cartViewHolder;
    }

    @NonNull


    @Override
    public void onBindViewHolder(@NonNull CartViewHolder holder, int position) {
        BookingModel orderModel = orderModels.get(position);
        Glide.with(context).load(orderModel.getPic1()).into(holder.tvimage);
        holder.orderShoesName.setText(orderModel.getPname());
        holder.orderShoesPrice.setText(orderModel.getAmount());
//        holder.orderShoesColor.setText(orderModel.getPcolor());
//        holder.orderShoesSize.setText(orderModel.getPsize());


        holder.orderCard.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                holder.tracker.setVisibility(View.VISIBLE);
            }
        });

        holder.tracker.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                holder.tracker.setVisibility(View.VISIBLE);

            }
        });
        holder.step1.setSubtitle("Your Order has Received,Order Will be Dispatch within few Hours");
        holder.step2.setSubtitle("Order dispatched from VINTAGGERSS's Warehouse");
        holder.step3.setSubtitle("Order is being Shipped");
        holder.step4.setSubtitle("Order is Out for delivery");
        holder.step5.setSubtitle("Delieverd order");





        if(orderModel.getStatus().equals("1")){
            holder.step1.setActive(true);
        }else if(orderModel.getStatus().equals("2")){
            holder.step2.setActive(true);

        }else if(orderModel.getStatus().equals("3")){
            holder.step3.setActive(true);

        }else if(orderModel.getStatus().equals("4")){
            holder.step4.setActive(true);

        }else{
            holder.step5.setActive(true);

        }



    }

    @Override
    public int getItemCount() {
        return orderModels.size();
    }

    public class CartViewHolder extends RecyclerView.ViewHolder {
        ImageView tvimage;
        SequenceLayout tracker;
        CardView orderCard;
        SequenceStep step1,step2,step3,step4,step5;
        TextView orderShoesName, orderShoesPrice;


        public CartViewHolder(@NonNull View itemView) {
            super(itemView);

            tvimage = itemView.findViewById(R.id.tvimage);
            orderShoesPrice = itemView.findViewById(R.id.orderShoesPrice);
            orderShoesName = itemView.findViewById(R.id.orderShoesName);


            step1=itemView.findViewById(R.id.step1);
            step2=itemView.findViewById(R.id.step2);
            step3=itemView.findViewById(R.id.step3);
            step4=itemView.findViewById(R.id.step4);
            step5=itemView.findViewById(R.id.step5);
            tracker=itemView.findViewById(R.id.tracker);
            orderCard=itemView.findViewById(R.id.orderCard);



        }
    }

}

