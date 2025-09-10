package com.example.version1.adapter;

import android.content.Context;
import android.content.Intent;
import android.provider.SyncStateContract;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;
import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;
import com.example.version1.R;
import com.example.version1.model.InputModel;
import java.util.List;
import com.example.version1.util.ConstantData;
import com.example.version1.CarDetailActivity;

public class AdapterInput extends RecyclerView.Adapter<AdapterInput.InputViewHolder> {

    private Context context;
    private List<InputModel> inputList;

    public AdapterInput(Context context, List<InputModel> inputList) {
        this.context = context;
        this.inputList = inputList;
    }

    @NonNull
    @Override
    public InputViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_input, parent, false);
        return new InputViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull InputViewHolder holder, int position) {
        InputModel input = inputList.get(position);

        holder.tv_car_name.setText(input.getCar_name());
        holder.tv_status.setText(input.getStatus());
        holder.tv_price.setText(input.getCar_price());
        holder.tv_description.setText(input.getCar_desc());
        holder.tv_engine.setText(input.getEngine());
        holder.tv_year.setText(input.getOld_year());
        holder.tv_speciality.setText(input.getSpeciality());

        Glide.with(context).load(ConstantData.SERVER_ADDRESS_IMG1 +  input.getPic1()).into(holder.img1);
        Glide.with(context).load(ConstantData.SERVER_ADDRESS_IMG1 +input.getPic2()).into(holder.img2);
        Glide.with(context).load(ConstantData.SERVER_ADDRESS_IMG1 +input.getPic3()).into(holder.img3);
        Glide.with(context).load(ConstantData.SERVER_ADDRESS_IMG1 +input.getPic4()).into(holder.img4);

        holder.img1.setOnClickListener(v -> {
            Intent intent=new Intent(holder.img1.getContext(),CarDetailActivity.class);
            intent.putExtra("model",input);
            holder.img1.getContext().startActivity(intent);

        });
    }

    @Override
    public int getItemCount() {
        return inputList.size();
    }

    public static class InputViewHolder extends RecyclerView.ViewHolder {
        TextView tv_car_name, tv_status, tv_price, tv_description, tv_engine, tv_year, tv_speciality;
        ImageView img1, img2, img3, img4;

        public InputViewHolder(@NonNull View itemView) {
            super(itemView);
            tv_car_name = itemView.findViewById(R.id.tv_car_name);
            tv_status = itemView.findViewById(R.id.tv_status);
            tv_price = itemView.findViewById(R.id.tv_price);
            tv_description = itemView.findViewById(R.id.tv_description);
            tv_engine = itemView.findViewById(R.id.tv_engine);
            tv_year = itemView.findViewById(R.id.tv_year);
            tv_speciality = itemView.findViewById(R.id.tv_speciality);
            img1 = itemView.findViewById(R.id.img1);
            img2 = itemView.findViewById(R.id.img2);
            img3 = itemView.findViewById(R.id.img3);
            img4 = itemView.findViewById(R.id.img4);
        }
    }
}
