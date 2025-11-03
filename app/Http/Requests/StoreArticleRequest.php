<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    /**
     * Xác định người dùng có được phép thực hiện request này không.
     */
    public function authorize(): bool
    {
        return false; // Cho phép tất cả (có thể thêm logic phân quyền sau)
    }

    /**
     * Các quy tắc validate.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:articles,title'],
            'body'  => ['required', 'string', 'min:10'],
        ];
    }

    /**
     * Các thông báo lỗi tùy chỉnh.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống',
            'title.unique'   => 'Tiêu đề đã tồn tại, vui lòng chọn tiêu đề khác',

            'body.required'  => 'Nội dung không được để trống',
            'body.min'       => 'Nội dung tối thiểu phải có :min ký tự',
        ];
    }

    /**
     * Đặt tên hiển thị cho các trường.
     */
    public function attributes(): array
    {
        return [
            'title' => 'Tiêu đề',
            'body'  => 'Nội dung',
        ];
    }
}
