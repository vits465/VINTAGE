package com.example.version1;

import android.app.AlertDialog;
import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.TextView;

import com.example.version1.util.*;

import androidx.fragment.app.Fragment;

public class ProfileFragment extends Fragment {
    private Button btnLogout;

    TextView username,mail;

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {
        View view = inflater.inflate(R.layout.fragment_profile, container, false);

        btnLogout = view.findViewById(R.id.btnLogout);
        username = view.findViewById(R.id.username);
        mail = view.findViewById(R.id.mail);
        btnLogout.setOnClickListener(v -> showLogoutConfirmation());

        SharedPreferences sp = getContext().getSharedPreferences(ConstantData.SP_NAME, Context.MODE_PRIVATE);

        username.setText("Hello, " + sp.getString(ConstantData.KEY_USERNAME,"Guest"));
        mail.setText("Hello, " + sp.getString(ConstantData.KEY_EMAIL,"Guest"));

        setupClickListeners(view);



        return view;

    }

    private void showLogoutConfirmation() {
        new AlertDialog.Builder(requireContext())
                .setTitle("Logout")
                .setMessage("Are you sure you want to logout?")
                .setPositiveButton("Yes", (dialog, which) -> {
                    // Close app completely
                    requireActivity().finishAffinity();
                    System.exit(0);
                })
                .setNegativeButton("No", (dialog, which) -> dialog.dismiss())
                .setCancelable(false)
                .show();
    }

    private void setupClickListeners(View view) {
        // My Orders
        view.findViewById(R.id.txtAdd).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), OrderHistoryActivity.class)));

        // About Us
        view.findViewById(R.id.txtAboutUs).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_aboutus.class)));

        // Contact Us
        view.findViewById(R.id.txtContactUs).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_contactus.class)));

        // Privacy Policy
        view.findViewById(R.id.txtPrivacyPolicy).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_privacypolicy.class)));

        // Terms & Conditions
        view.findViewById(R.id.txtTermsAndCondi).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_termcondition.class)));
    }
}
