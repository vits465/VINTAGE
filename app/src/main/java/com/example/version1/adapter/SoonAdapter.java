package com.example.version1.adapter;

import android.content.Context;
import android.content.Intent;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;
import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;
import com.bumptech.glide.Glide;
import com.example.version1.R;
import com.example.version1.model.SoonModel;
import com.example.version1.util.ConstantData;
import com.example.version1.*;
import java.util.List;

public class SoonAdapter extends RecyclerView.Adapter<SoonAdapter.SoonViewHolder> {

    private Context context;
    private List<SoonModel> soonList;

    public SoonAdapter(Context context, List<SoonModel> soonList) {
        this.context = context;
        this.soonList = soonList;
    }

    @NonNull
    @Override
    public SoonViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.activity_item_soon, parent, false);
        return new SoonViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull SoonViewHolder holder, int position) {
        SoonModel item = soonList.get(position);

        // Set text values
        holder.tvCarName.setText(item.getCar_name());
        holder.tvPrice.setText("$" + item.getCar_price());
        holder.tvDate.setText(item.getDate());

        // Load images using Glide
        Glide.with(context)
                .load(ConstantData.SERVER_ADDRESS_IMG1 + item.getCar_pic1())
                .into(holder.imgMain);

        Glide.with(context)
                .load(ConstantData.SERVER_ADDRESS_IMG1 + item.getCar_pic2())
                .into(holder.imgSecondary);

        // Click listener
        holder.itemView.setOnClickListener(v -> {
            Intent intent = new Intent(context,carsoon.class);
            intent.putExtra("soonModel", item);
            context.startActivity(intent);
        });
    }

    @Override
    public int getItemCount() {
        return soonList.size();
    }

    public static class SoonViewHolder extends RecyclerView.ViewHolder {
        ImageView imgMain, imgSecondary;
        TextView tvCarName, tvPrice, tvDate;

        public SoonViewHolder(@NonNull View itemView) {
            super(itemView);
            imgMain = itemView.findViewById(R.id.img_main);
            imgSecondary = itemView.findViewById(R.id.img_secondary);
            tvCarName = itemView.findViewById(R.id.tv_car_name);
            tvPrice = itemView.findViewById(R.id.tv_price);
            tvDate = itemView.findViewById(R.id.tv_date);
        }
    }
}